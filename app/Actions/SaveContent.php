<?php

namespace App\Actions;

use App\Models\Chapter;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\User;
use App\Support\YouTube;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class SaveContent
{
    public function handle(Course|Chapter|Lesson $record, array $data, string $path): Course|Chapter|Lesson
    {
        $chapter = $record instanceof Lesson ? Chapter::findOrFail($record->chapter_id ?? $data['chapter_id']) : null;

        return DB::transaction(function () use ($chapter, $record, $data, $path) {
            $actor = User::sharedLock()->find(auth()->id());
            Gate::forUser($actor)->authorize($record->exists ? 'update' : 'create', $record->exists ? $record : $record::class);
            if ($record instanceof Lesson) {

                $courseId = $chapter->course_id;
                $data['chapter_id'] = $chapter->id;
                $data['youtube_id'] = $data['kind'] === 'video' ? YouTube::id($data['youtube_url'] ?? '') : null;
                $data['body'] = $data['kind'] === 'text' ? ($data['body'] ?? null) : null;
                if (blank($data['body']) && ! $data['youtube_id']) {
                    $key = $data['kind'] === 'text' ? 'body' : 'youtube_url';
                    throw ValidationException::withMessages(["$path.$key" => 'Materi belum valid.']);
                }
            } elseif ($record instanceof Chapter) {
                $courseId = $record->course_id ?? $data['course_id'];
                $data['course_id'] = $courseId;
            } else {
                $courseId = $record->id;
            }
            // All writes in this tree serialize on the same course row.
            $course = $courseId ? Course::lockForUpdate()->findOrFail($courseId) : $record;
            if ($record instanceof Course) {
                $record = $course;
            }
            if ($record instanceof Chapter || $record instanceof Lesson) {
                $parent = $record instanceof Chapter ? 'course_id' : 'chapter_id';
                $occupied = $record->newQuery()->where($parent, $data[$parent])->where('position', $data['position'])
                    ->when($record->exists, fn ($q) => $q->whereKeyNot($record->id))->lockForUpdate()->first();
                if ($occupied) {
                    throw ValidationException::withMessages(["$path.position" => 'Nomor urut sudah digunakan. Pilih nomor lain.']);
                }
            }
            if ($record instanceof Lesson && $record->exists) {
                $expected = (int) ($data['revision'] ?? $record->revision);
                $record = Lesson::lockForUpdate()->findOrFail($record->id);
                if ($record->revision !== $expected) {
                    throw ValidationException::withMessages(["$path.title" => 'Pelajaran sudah diubah. Buka kembali formulir.']);
                }
                $record->revision++;
            }
            $record->fill($data);
            if ($record instanceof Lesson && $record->isDirty(['title', 'kind', 'body', 'youtube_id'])) {
                $record->clearReview();
            }
            $record->save();
            if ($course->isPublished() && ! $course->hasPublishedLesson()) {
                throw ValidationException::withMessages(["$path.status" => 'Kursus terbit harus memiliki pelajaran dalam bab terbit. Simpan kursus sebagai draf terlebih dahulu.']);
            }

            return $record;
        }, 3);
    }
}
