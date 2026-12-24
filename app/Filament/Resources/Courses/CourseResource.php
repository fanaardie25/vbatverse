<?php

namespace App\Filament\Resources\Courses;

use App\Actions\SaveContent;
use App\Filament\Resources\Courses\Pages\ManageCourses;
use App\Models\Course;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class CourseResource extends Resource
{
    protected static ?string $model = Course::class;

    protected static ?string $modelLabel = 'kursus';

    protected static ?string $pluralModelLabel = 'Kursus';

    protected static string|\UnitEnum|null $navigationGroup = 'Materi';

    protected static ?int $navigationSort = 2;

    private const STATUSES = ['draft' => 'Draf', 'published' => 'Terbit', 'archived' => 'Arsip'];

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')->label('Judul')->required()->maxLength(255),
            TextInput::make('slug')->label('Slug URL')->required()->maxLength(180)->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/')->unique(ignoreRecord: true)
                ->helperText('Contoh: dasar-servis-hp'),
            Select::make('category_id')->label('Kategori')->relationship('category', 'name')->required()->searchable()->preload(),
            Select::make('access_type')->label('Akses')
                ->options(['free' => 'Gratis', 'premium' => 'Premium'])->required()->in(['free', 'premium'])->default('free'),
            Textarea::make('summary')->label('Ringkasan')->maxLength(3000)->required()->columnSpanFull(),
            Select::make('status')->label('Status')
                ->helperText('Mulai sebagai draf. Terbitkan bab dan pelajaran sebelum menerbitkan kursus.')
                ->options(self::STATUSES)->required()->default('draft')->in(array_keys(self::STATUSES)),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('title')->label('Judul')->searchable()->sortable(),
            TextColumn::make('category.name')->label('Kategori'),
            TextColumn::make('access_type')->label('Akses')->formatStateUsing(fn ($state) => $state === 'free' ? 'Gratis' : 'Premium'),
            TextColumn::make('status')->label('Status')->badge()->formatStateUsing(fn ($state) => self::STATUSES[$state]),
            TextColumn::make('slug')->label('Slug')->copyable(),
        ])
            ->recordActions([
                Action::make('open')->label('Buka kursus')->visible(fn (Course $record) => $record->isPublished())->url(fn (Course $record) => route('courses.show', $record->slug))->openUrlInNewTab(),
                EditAction::make()->label('Ubah')
                    ->using(fn ($record, array $data, $livewire) => app(SaveContent::class)->handle($record, $data, $livewire->getSchema($livewire->getMountedActionSchemaName())->getStatePath()))])
            ->filters([
                SelectFilter::make('status')->label('Status')
                    ->options(self::STATUSES),
                SelectFilter::make('category')->label('Kategori')->relationship('category', 'name'),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageCourses::route('/')];
    }
}
