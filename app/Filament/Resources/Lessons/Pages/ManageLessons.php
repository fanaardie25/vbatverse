<?php

namespace App\Filament\Resources\Lessons\Pages;

use App\Actions\SaveContent;
use App\Filament\Actions\TracksReviewTarget;
use App\Filament\Resources\Lessons\LessonResource;
use App\Models\Lesson;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageLessons extends ManageRecords
{
    use TracksReviewTarget;

    protected static string $resource = LessonResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()->label('Tambah pelajaran')->using(fn (array $data, $livewire) => app(SaveContent::class)->handle(new Lesson, $data, $livewire->getSchema($livewire->getMountedActionSchemaName())->getStatePath()))];
    }
}
