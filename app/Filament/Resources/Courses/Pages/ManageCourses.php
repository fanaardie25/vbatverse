<?php

namespace App\Filament\Resources\Courses\Pages;

use App\Actions\SaveContent;
use App\Filament\Resources\Courses\CourseResource;
use App\Models\Course;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageCourses extends ManageRecords
{
    protected static string $resource = CourseResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()->label('Tambah kursus')->using(fn (array $data, $livewire) => app(SaveContent::class)->handle(new Course, $data, $livewire->getSchema($livewire->getMountedActionSchemaName())->getStatePath()))];
    }
}
