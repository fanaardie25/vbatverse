<?php

namespace App\Filament\Resources\Quizzes;

use App\Actions\SaveQuiz;
use App\Filament\Actions\ReviewAction;
use App\Filament\Resources\Quizzes\Pages\ManageQuizzes;
use App\Models\Quiz;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Validation\ValidationException;

class QuizResource extends Resource
{
    protected static ?string $model = Quiz::class;

    protected static ?string $modelLabel = 'kuis';

    protected static ?string $pluralModelLabel = 'Kuis';

    protected static string|\UnitEnum|null $navigationGroup = 'Materi';

    protected static ?int $navigationSort = 5;

    private const STATUSES = ['draft' => 'Draf', 'published' => 'Terbit', 'archived' => 'Arsip'];

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Hidden::make('revision'),
            Select::make('lesson_id')->label('Pelajaran')
                ->relationship('lesson', 'title', fn ($query) => $query->with('chapter.course'))
                ->getOptionLabelFromRecordUsing(fn ($record) => $record->chapter->course->title.' / '.$record->chapter->title.' / '.$record->title)
                ->searchable()->preload()->required()->unique(ignoreRecord: true)->disabledOn('edit')->columnSpanFull(),
            TextInput::make('title')->label('Judul kuis')->required()->maxLength(255)->columnSpanFull(),
            TextInput::make('pass_percent')->label('Nilai lulus')->suffix('%')->integer()->minValue(0)->maxValue(100)->default(70)->required(),
            Select::make('status')->label('Status')->options(self::STATUSES)->default('draft')->required(),
            Repeater::make('questions')->label('Soal')->columnSpanFull()->defaultItems(0)->addActionLabel('Tambah soal')
                ->helperText('Setiap soal yang diterbitkan memerlukan minimal dua pilihan dan satu jawaban benar.')
                ->schema([
                    Textarea::make('prompt')->label('Pertanyaan')->required()->maxLength(3000)->rows(2),
                    Repeater::make('options')->label('Pilihan jawaban')->defaultItems(2)->addActionLabel('Tambah pilihan')
                        ->schema([
                            TextInput::make('label')->label('Jawaban')->required()->maxLength(1000),
                            Toggle::make('is_correct')->label('Benar')->default(false)->rule('boolean'),
                        ])->columns(2),
                ]),
        ])->columns(2);
    }

    public static function save(Quiz $record, array $data, ManageQuizzes $page): Quiz
    {
        try {
            return app(SaveQuiz::class)->handle($record, $data);
        } catch (ValidationException $e) {
            $path = $page->getSchema($page->getMountedActionSchemaName())->getStatePath();
            throw ValidationException::withMessages(collect($e->errors())->mapWithKeys(fn ($errors, $key) => ["$path.$key" => $errors])->all());
        }
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('title')->label('Kuis')->searchable(),
            TextColumn::make('lesson.title')->label('Pelajaran')->searchable(),
            TextColumn::make('questions_count')->counts('questions')->label('Soal'),
            TextColumn::make('pass_percent')->label('Lulus')->suffix('%'),
            ...ReviewAction::columns(),
            TextColumn::make('status')->label('Status')->badge()->formatStateUsing(fn ($state) => self::STATUSES[$state]),
        ])->recordActions([
            ReviewAction::make(),
            EditAction::make()->label('Ubah')
                ->mutateRecordDataUsing(fn (array $data, Quiz $record) => array_replace($data, ['questions' => $record->editorData()]))
                ->using(fn (Quiz $record, array $data, $livewire) => self::save($record, $data, $livewire)),
        ]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageQuizzes::route('/')];
    }
}
