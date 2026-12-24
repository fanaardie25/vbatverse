<?php

namespace App\Filament\Resources\Chapters;

use App\Actions\SaveContent;
use App\Filament\Resources\Chapters\Pages\ManageChapters;
use App\Models\Chapter;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ChapterResource extends Resource
{
    protected static ?string $model = Chapter::class;

    protected static ?string $modelLabel = 'bab';

    protected static ?string $pluralModelLabel = 'Bab';

    protected static string|\UnitEnum|null $navigationGroup = 'Materi';

    protected static ?int $navigationSort = 3;

    private const STATUSES = ['draft' => 'Draf', 'published' => 'Terbit', 'archived' => 'Arsip'];

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('course_id')->label('Kursus')->relationship('course', 'title')->required()->searchable()->preload()->disabledOn('edit'),
            TextInput::make('title')->label('Judul')->required()->maxLength(255),
            TextInput::make('position')->label('Urutan')->integer()->minValue(1)->maxValue(99999)->required(),
            Select::make('status')->label('Status')
                ->options(self::STATUSES)->required()->default('draft')->in(array_keys(self::STATUSES)),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('course.title')->label('Kursus')->searchable(),
            TextColumn::make('position')->label('Urutan')->sortable(),
            TextColumn::make('title')->label('Judul')->searchable()->sortable(),
            TextColumn::make('status')->label('Status')->badge()->formatStateUsing(fn ($state) => self::STATUSES[$state]),
        ])
            ->recordActions([
                EditAction::make()->label('Ubah')
                    ->using(fn ($record, array $data, $livewire) => app(SaveContent::class)->handle($record, $data, $livewire->getSchema($livewire->getMountedActionSchemaName())->getStatePath()))])
            ->filters([
                SelectFilter::make('status')->label('Status')
                    ->options(self::STATUSES),
                SelectFilter::make('course')->label('Kursus')->relationship('course', 'title'),
            ])->defaultSort('position');
    }

    public static function getPages(): array
    {
        return ['index' => ManageChapters::route('/')];
    }
}
