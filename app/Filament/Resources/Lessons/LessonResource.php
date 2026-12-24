<?php

namespace App\Filament\Resources\Lessons;

use App\Actions\SaveContent;
use App\Filament\Actions\ReviewAction;
use App\Filament\Resources\Lessons\Pages\ManageLessons;
use App\Models\Lesson;
use App\Support\YouTube;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class LessonResource extends Resource
{
    protected static ?string $model = Lesson::class;

    protected static ?string $modelLabel = 'pelajaran';

    protected static ?string $pluralModelLabel = 'Pelajaran';

    protected static string|\UnitEnum|null $navigationGroup = 'Materi';

    protected static ?int $navigationSort = 4;

    private const STATUSES = ['draft' => 'Draf', 'published' => 'Terbit', 'archived' => 'Arsip'];

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Hidden::make('revision'),
            Select::make('chapter_id')->label('Bab')->relationship('chapter', 'title', fn ($query) => $query->with('course'))
                ->getOptionLabelFromRecordUsing(fn ($record) => $record->course->title.' / '.$record->title)->searchable()->preload()->required()->disabledOn('edit'),
            TextInput::make('title')->label('Judul')->required()->maxLength(255),
            TextInput::make('position')->label('Urutan')->integer()->minValue(1)->maxValue(99999)->required(),
            Select::make('status')->label('Status')
                ->options(self::STATUSES)->required()->default('draft')->in(array_keys(self::STATUSES)),
            Select::make('kind')->label('Format')->required()
                ->options(['text' => 'Teks', 'video' => 'Video YouTube'])->in(['text', 'video'])->default('text')->live(),
            Textarea::make('body')->label('Isi pelajaran')->rows(8)->required()->visible(fn (Get $get) => $get('kind') === 'text')->columnSpanFull(),
            TextInput::make('youtube_url')->label('Tautan YouTube')
                ->helperText('Gunakan tautan HTTPS video unlisted. Periksa izin semat melalui pratinjau sebelum terbit.')->visible(fn (Get $get) => $get('kind') === 'video')->required()->maxLength(2048)
                ->rules([fn () => function (string $attribute, $value, $fail) {
                    if (! YouTube::id((string) $value)) {
                        $fail('Tautan YouTube tidak valid.');
                    }
                }])->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('chapter.course.title')->label('Kursus'),
            TextColumn::make('chapter.title')->label('Bab')->searchable(),
            TextColumn::make('position')->label('Urutan')->sortable(),
            TextColumn::make('title')->label('Judul')->searchable()->sortable(),
            TextColumn::make('kind')->label('Format')->formatStateUsing(fn ($state) => $state === 'video' ? 'Video' : 'Teks'),
            ...ReviewAction::columns(),
            TextColumn::make('status')->label('Status')->badge()->formatStateUsing(fn ($state) => self::STATUSES[$state]),
        ])
            ->recordActions([
                ReviewAction::make(),
                Action::make('preview')->label('Pratinjau')
                    ->modalHeading(fn (Lesson $record) => $record->title)
                    ->modalContent(fn (Lesson $record) => view('components.lesson-content', ['lesson' => $record]))->modalSubmitAction(false)->modalCancelActionLabel('Tutup'),
                EditAction::make()->label('Ubah')
                    ->mutateRecordDataUsing(function (array $data, Lesson $record) {
                        $data['youtube_url'] = $record->youtube_url;

                        return $data;
                    })
                    ->using(fn ($record, array $data, $livewire) => app(SaveContent::class)->handle($record, $data, $livewire->getSchema($livewire->getMountedActionSchemaName())->getStatePath()))])
            ->filters([
                SelectFilter::make('status')->label('Status')
                    ->options(self::STATUSES),
                SelectFilter::make('chapter')->label('Bab')->relationship('chapter', 'title'),
            ])->defaultSort('position');
    }

    public static function getPages(): array
    {
        return ['index' => ManageLessons::route('/')];
    }
}
