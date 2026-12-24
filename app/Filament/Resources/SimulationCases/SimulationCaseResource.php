<?php

namespace App\Filament\Resources\SimulationCases;

use App\Actions\SaveSimulationCase;
use App\Filament\Actions\ReviewAction;
use App\Filament\Resources\SimulationCases\Pages\ManageSimulationCases;
use App\Models\SimulationCase;
use App\Models\SimulationChoice;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Validation\ValidationException;

class SimulationCaseResource extends Resource
{
    protected static ?string $model = SimulationCase::class;

    protected static ?string $modelLabel = 'kasus diagnosis';

    protected static ?string $pluralModelLabel = 'Kasus diagnosis';

    protected static string|\UnitEnum|null $navigationGroup = 'Materi';

    protected static ?int $navigationSort = 6;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Hidden::make('revision'),
            Select::make('lesson_id')->label('Pelajaran')
                ->relationship('lesson', 'title', fn ($query) => $query->with('chapter.course'))
                ->getOptionLabelFromRecordUsing(fn ($record) => $record->chapter->course->title.' / '.$record->chapter->title.' / '.$record->title)
                ->searchable()->preload()->required()->disabledOn('edit')->columnSpanFull(),
            TextInput::make('title')->label('Judul kasus')->required()->maxLength(255)->columnSpanFull()
                ->helperText('Kasus tetap draf dan hanya tersedia di panel admin. Perubahan isi membatalkan tinjauan.'),
            Textarea::make('complaint')->label('Keluhan pelanggan')->maxLength(5000),
            Textarea::make('initial_conditions')->label('Kondisi awal')->maxLength(5000),
            Textarea::make('hidden_facts')->label('Fakta tersembunyi untuk pengajar')->maxLength(5000)->columnSpanFull(),
            TagsInput::make('required_evidence')->label('Kode bukti wajib')->placeholder('Ketik kode lalu tekan Enter')
                ->helperText('Gunakan kode bukti yang dihasilkan pertanyaan atau tindakan. Contoh cable_only.')->columnSpanFull(),
            Repeater::make('choices')->label('Pilihan kasus')->defaultItems(0)->addActionLabel('Tambah pilihan')->columnSpanFull()
                ->schema([
                    TextInput::make('code')->label('Kode pilihan')->required()->maxLength(64)->regex(SaveSimulationCase::CODE)->distinct()
                        ->helperText('Awali dengan huruf kecil. Gunakan huruf kecil, angka dan garis bawah.'),
                    Select::make('kind')->label('Jenis')->options(SimulationChoice::KINDS)->live()->required(),
                    Textarea::make('label')->label('Teks pilihan')->maxLength(1000)->required()->rows(2)->columnSpanFull(),
                    Textarea::make('outcome')->label('Hasil')->maxLength(3000)->rows(2),
                    Textarea::make('hint')->label('Petunjuk')->maxLength(3000)->rows(2),
                    TextInput::make('evidence_code')->label('Kode bukti yang diperoleh')->maxLength(64)
                        ->regex(SaveSimulationCase::CODE)->visible(fn (Get $get) => $get('kind') !== 'diagnosis'),
                    Toggle::make('is_correct')->label('Diagnosis benar')->default(false)->visible(fn (Get $get) => $get('kind') === 'diagnosis'),
                ])->columns(2),
        ])->columns(2);
    }

    public static function save(SimulationCase $record, array $data, ManageSimulationCases $page): SimulationCase
    {
        try {
            return app(SaveSimulationCase::class)->handle($record, $data);
        } catch (ValidationException $e) {
            $path = $page->getSchema($page->getMountedActionSchemaName())->getStatePath();
            $errors = [];
            foreach ($e->errors() as $key => $messages) {
                $field = explode('.', $key)[0];
                $errors["$path.$field"] = $messages;
            }
            throw ValidationException::withMessages($errors);
        }
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('title')->label('Kasus')->searchable(),
            TextColumn::make('lesson.title')->label('Pelajaran')->searchable(),
            TextColumn::make('choices_count')->counts('choices')->label('Pilihan'),
            ...ReviewAction::columns(),
            TextColumn::make('status')->label('Status')->badge()->formatStateUsing(fn () => 'Draf'),
        ])->recordActions([
            ReviewAction::make(),
            EditAction::make()->label('Ubah')
                ->mutateRecordDataUsing(fn (array $data, SimulationCase $record) => array_replace($data, [
                    'hidden_facts' => $record->hidden_facts, 'required_evidence' => $record->required_evidence, 'choices' => $record->editorData(),
                ]))
                ->using(fn (SimulationCase $record, array $data, $livewire) => self::save($record, $data, $livewire)),
        ]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageSimulationCases::route('/')];
    }
}
