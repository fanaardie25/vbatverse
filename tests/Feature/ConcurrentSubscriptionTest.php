<?php

namespace Tests\Feature;

use App\Actions\ManageSubscription;
use App\Models\SubscriptionPlan;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

class ConcurrentSubscriptionTest extends TestCase
{
    public function test_parallel_activation_waits_for_the_student_lock_and_appends_after_commit(): void
    {
        config(['database.connections.contender' => config('database.connections.mysql')]);
        $first = DB::connection('mysql');
        $second = DB::connection('contender');
        $this->assertSame('vbatverse_testing', $second->scalar('SELECT DATABASE()'));
        $this->assertNotSame($first->scalar('SELECT CONNECTION_ID()'), $second->scalar('SELECT CONNECTION_ID()'));
        $second->statement('SET SESSION innodb_lock_wait_timeout = 1');
        $ids = [];
        $plan = null;
        $operations = [(string) Str::uuid(), (string) Str::uuid()];

        try {
            // Both connections must see committed fixtures before the first activation.
            $admin = User::factory()->admin()->create();
            $ids[] = $admin->id;
            $student = User::factory()->create();
            $ids[] = $student->id;
            $plan = SubscriptionPlan::factory()->create();
            $this->assertSame(2, $second->table('users')->whereIn('id', $ids)->count());
            $this->assertTrue($second->table('subscription_plans')->where('id', $plan->id)->exists());
            $this->actingAs($admin);
            $service = app(ManageSubscription::class);
            $first->beginTransaction();
            $period = $service->activate($student, $plan, $operations[0]);
            DB::setDefaultConnection('contender');
            try {
                $service->activate($student, $plan, $operations[1]);
                $this->fail('Aktivasi kedua harus menunggu kunci siswa.');
            } catch (QueryException $exception) {
                $this->assertSame(1205, $exception->errorInfo[1]);
            }
            $first->commit();
            $this->assertSame($period->id, $service->activate($student, $plan, $operations[0])->id);
            $next = $service->activate($student, $plan, $operations[1]);
            $this->assertTrue($period->ends_at->equalTo($next->starts_at));
            $this->assertSame(2, $second->table('subscriptions')->where('user_id', $student->id)->count());
        } finally {
            DB::setDefaultConnection('mysql');
            DB::purge('contender');
            $first->rollBack(0);
            $first->transaction(function () use ($first, $operations, $ids, $plan) {
                $first->table('subscriptions')->whereIn('operation_id', $operations)->whereIn('user_id', $ids)->delete();
                if ($plan) {
                    $first->table('subscription_plans')->where('id', $plan->id)->delete();
                }
                $first->table('users')->whereIn('id', $ids)->delete();
            });
        }
    }
}
