<?php

namespace App\Filament\Resources\Chapters\Pages;

use App\Actions\SaveContent;
use App\Filament\Resources\Chapters\ChapterResource;
use App\Models\Chapter;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageChapters extends ManageRecords
{
    protected static string $resource = ChapterResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()->label('Tambah bab')->using(fn (array $data, $livewire) => app(SaveContent::class)->handle(new Chapter, $data, $livewire->getSchema($livewire->getMountedActionSchemaName())->getStatePath()))];
    }
}
