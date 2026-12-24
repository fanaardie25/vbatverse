<?php

namespace App\Filament\Resources\Subscriptions;

use App\Actions\ManageSubscription;
use App\Filament\Resources\Subscriptions\Pages\ManageSubscriptions;
use App\Models\Subscription;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Validation\ValidationException;

class SubscriptionResource extends Resource
{
    protected static ?string $model = Subscription::class;

    protected static ?string $modelLabel = 'langganan siswa';

    protected static ?string $pluralModelLabel = 'Langganan siswa';

    protected static string|\UnitEnum|null $navigationGroup = 'Langganan';

    protected static ?int $navigationSort = 2;

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('user.email')->label('Siswa')->searchable(),
            TextColumn::make('subscriptionPlan.name')->label('Paket'),
            TextColumn::make('status')->label('Status')->badge(),
            TextColumn::make('starts_at')->label('Mulai (WIB)')->dateTime('d/m/Y H:i', 'Asia/Jakarta')->sortable(),
            TextColumn::make('ends_at')->label('Berakhir (WIB)')->dateTime('d/m/Y H:i', 'Asia/Jakarta')->sortable(),
            TextColumn::make('activator.name')->label('Diaktifkan oleh'),
            TextColumn::make('revoker.name')->label('Dicabut oleh')->toggleable(),
            TextColumn::make('reason')->label('Alasan')->wrap()->toggleable(),
        ])
            ->recordActions([
                Action::make('revoke')->label('Cabut akses')->color('danger')->authorize('update')->visible(fn (Subscription $record) => ! $record->revoked_at && $record->ends_at->isFuture())
                    ->modalHeading('Cabut seluruh sisa akses premium')
                    ->modalDescription('Semua periode berjalan dan mendatang untuk siswa ini akan dicabut sekarang. Riwayat tetap tersimpan.')
                    ->modalSubmitActionLabel('Cabut akses')->schema([Textarea::make('reason')->label('Alasan')->required()->maxLength(500)])
                    ->action(function (Subscription $record, array $data, $livewire) {
                        try {
                            app(ManageSubscription::class)->revoke($record, $data['reason']);
                        } catch (ValidationException $exception) {
                            $path = $livewire->getSchema($livewire->getMountedActionSchemaName())->getStatePath();
                            throw ValidationException::withMessages(["$path.reason" => $exception->errors()['reason']]);
                        }
                    }),
            ])
            ->defaultSort('id', 'desc');
    }

    public static function getPages(): array
    {
        return ['index' => ManageSubscriptions::route('/')];
    }
}
