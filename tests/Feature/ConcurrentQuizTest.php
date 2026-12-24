<?php

namespace Tests\Feature;

use App\Actions\StartQuiz;
use App\Actions\SubmitQuiz;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Tests\CreatesLearningCourse;
use Tests\TestCase;

class ConcurrentQuizTest extends TestCase
{
    use CreatesLearningCourse;

    public function test_competing_submit_waits_and_cannot_replace_committed_result(): void
    {
        config(['database.connections.contender' => config('database.connections.mysql')]);
        $first = DB::connection('mysql');
        $second = DB::connection('contender');
        $this->assertSame('vbatverse_testing', $second->scalar('SELECT DATABASE()'));
        $this->assertNotSame($first->scalar('SELECT CONNECTION_ID()'), $second->scalar('SELECT CONNECTION_ID()'));
        $second->statement('SET SESSION innodb_lock_wait_timeout = 1');
        [$student,$course,$lesson,$enrollment] = $this->classroom();
        [$quiz,$answers,$wrong] = $this->quizFor($lesson);
        $this->actingAs($student);
        $attempt = app(StartQuiz::class)->handle($student, $quiz);
        try {
            $this->assertTrue($second->table('quiz_attempts')->where('id', $attempt->id)->exists());
            $first->beginTransaction();
            $service = app(SubmitQuiz::class);
            $service->handle($student, $attempt, $answers);
            DB::setDefaultConnection('contender');
            try {
                $service->handle($student, $attempt, $wrong);
                $this->fail('Submit kedua harus menunggu transaksi pertama.');
            } catch (QueryException $e) {
                $this->assertSame(1205, $e->errorInfo[1]);
            }
            $first->commit();
            $result = $service->handle($student, $attempt, $wrong);
            $this->assertSame(3, $result->correct_count);
            $this->assertFalse($result->rewardGranted);
            $this->assertSame(1, $second->table('reward_grants')->where('user_id', $student->id)->count());
            $this->assertSame(20, (int) $second->table('reward_grants')->where('user_id', $student->id)->sum('xp'));
            $this->assertSame(1, $second->table('user_achievements')->where('user_id', $student->id)->count());
            $this->assertSame(3, $second->table('quiz_answers')->where('quiz_attempt_id', $attempt->id)->count());
        } finally {
            DB::setDefaultConnection('mysql');
            DB::purge('contender');
            $first->rollBack(0);
            $first->transaction(function () use ($first, $student, $course, $lesson, $quiz, $enrollment, $attempt) {
                foreach (['reward_grants', 'activity_days', 'user_achievements'] as $table) {
                    $first->table($table)->where('user_id', $student->id)->delete();
                }
                $first->table('quiz_answers')->where('quiz_attempt_id', $attempt->id)->delete();
                $first->table('quiz_attempts')->where('id', $attempt->id)->delete();
                $first->table('questions')->where('quiz_id', $quiz->id)->delete();
                $first->table('quizzes')->where('id', $quiz->id)->delete();
                $first->table('enrollments')->where('id', $enrollment->id)->delete();
                $first->table('lessons')->where('id', $lesson->id)->delete();
                $first->table('chapters')->where('id', $lesson->chapter_id)->delete();
                $first->table('courses')->where('id', $course->id)->delete();
                $first->table('categories')->where('id', $course->category_id)->delete();
                $first->table('users')->where('id', $student->id)->delete();
            });
        }
    }
}
