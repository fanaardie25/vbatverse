<?php

namespace App\Filament\Actions;

use App\Actions\ReviewMaterial;
use Filament\Actions\Action;
use Filament\Forms\Components\Checkbox;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Validation\ValidationException;

final class ReviewAction
{
    public static function columns(): array
    {
        return [
            TextColumn::make('reviewed_at')->label('Tinjauan (WIB)')->dateTime('d/m/Y H:i', 'Asia/Jakarta')->placeholder('Belum ditinjau')->sortable(),
            TextColumn::make('reviewer.name')->label('Pemeriksa')->placeholder('—'),
        ];
    }

    public static function make(): Action
    {
        return Action::make('review')->authorize('update')
            ->label(fn ($record) => $record->reviewed_at ? 'Lihat tinjauan' : 'Tinjau')
            ->modalHeading(fn ($record) => 'Tinjauan teknis · '.$record->title)
            ->modalContent(fn ($record) => view('filament.material-review', ['material' => $record]))
            ->modalSubmitAction(fn ($record, $action) => $record->reviewed_at ? false : $action->label('Catat persetujuan'))
            ->modalCancelActionLabel('Tutup')
            ->fillForm(function ($record, $livewire) {
                $livewire->reviewTarget = [$record->id, $record->revision];

                return ['confirmed' => false];
            })
            ->schema([
                Checkbox::make('confirmed')->label('Saya mengonfirmasi teknisi telah memeriksa dan menyetujui isi revisi ini.')
                    ->visible(fn ($record) => ! $record->reviewed_at)
                    ->accepted()->validationMessages(['accepted' => 'Konfirmasikan pemeriksaan teknis terlebih dahulu.']),
            ])
            ->action(function ($record, $livewire, array $data) {
                abort_unless(($data['confirmed'] ?? false) && ($livewire->reviewTarget[0] ?? null) === $record->id, 403);
                try {
                    app(ReviewMaterial::class)->handle($record, $livewire->reviewTarget[1]);
                } catch (ValidationException $e) {
                    $path = $livewire->getSchema($livewire->getMountedActionSchemaName())->getStatePath();
                    throw ValidationException::withMessages(["$path.confirmed" => $e->errors()['confirmed']]);
                }
                Notification::make()->title('Tinjauan teknis tersimpan')->success()->send();
            });
    }
}
