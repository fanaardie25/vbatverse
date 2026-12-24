<?php

namespace App\Filament\Resources\Subscriptions\Pages;

use App\Actions\ManageSubscription;
use App\Filament\Resources\Subscriptions\SubscriptionResource;
use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ManageRecords;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ManageSubscriptions extends ManageRecords
{
    protected static string $resource = SubscriptionResource::class;

    protected function getHeaderActions(): array
    {
        return [Action::make('activate')->label('Aktifkan atau perpanjang')->authorize('create', Subscription::class)
            ->modalHeading('Tambah satu bulan akses premium')->modalDescription('Periode baru dimulai sekarang atau setelah periode terakhir berakhir. Semua kursus premium termasuk dalam paket.')->modalSubmitActionLabel('Simpan aktivasi')
            ->schema([
                Hidden::make('operation_id')->default(fn () => (string) Str::uuid())->required()->rule('uuid'),
                Select::make('user_id')->label('Siswa')->searchable()->required()
                    ->getSearchResultsUsing(fn (string $search) => User::where('role', 'student')->where('is_active', true)->where(fn ($q) => $q->where('name', 'like', "%$search%")->orWhere('email', 'like', "%$search%"))->limit(50)->get()->mapWithKeys(fn ($u) => [$u->id => $u->name.' ('.$u->email.')'])->all())
                    ->getOptionLabelUsing(fn ($value) => User::find($value)?->email)->helperText('Cari nama atau alamat email siswa aktif.'),
                Select::make('subscription_plan_id')->label('Paket bulanan')->required()->options(fn () => SubscriptionPlan::where('is_active', true)->get()->mapWithKeys(fn ($p) => [$p->id => $p->name.' · Rp'.number_format($p->price_idr, 0, ',', '.')])->all()),
            ])->action(function (array $data, $livewire) {
                try {
                    app(ManageSubscription::class)->activate(User::findOrFail($data['user_id']), SubscriptionPlan::findOrFail($data['subscription_plan_id']), $data['operation_id']);
                } catch (ValidationException $e) {
                    $path = $livewire->getSchema($livewire->getMountedActionSchemaName())->getStatePath();
                    throw ValidationException::withMessages(collect($e->errors())->mapWithKeys(fn ($messages, $key) => ["$path.$key" => $messages])->all());
                }
                Notification::make()->title('Periode langganan tersimpan')->success()->send();
            })];
    }
}
