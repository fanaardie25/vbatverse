<?php

namespace App\Filament\Resources\SubscriptionPlans;

use App\Filament\Resources\SubscriptionPlans\Pages\ManageSubscriptionPlans;
use App\Models\SubscriptionPlan;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SubscriptionPlanResource extends Resource
{
    protected static ?string $model = SubscriptionPlan::class;

    protected static ?string $modelLabel = 'paket bulanan';

    protected static ?string $pluralModelLabel = 'Paket bulanan';

    protected static string|\UnitEnum|null $navigationGroup = 'Langganan';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('Nama paket')->required()->maxLength(120),
            TextInput::make('code')->label('Kode paket')->required()->maxLength(40)->regex('/^[a-z0-9_-]+$/')->unique(ignoreRecord: true),
            TextInput::make('price_idr')->label('Harga per bulan')->prefix('Rp')->integer()->required()->minValue(0)->maxValue(999999999),
            Toggle::make('is_active')->label('Tersedia untuk aktivasi baru')->default(true)->required()->rule('boolean')
                ->helperText('Menonaktifkan paket tidak mencabut akses yang sudah diberikan.'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('name')->label('Nama')->searchable(),
            TextColumn::make('code')->label('Kode'),
            TextColumn::make('price_idr')->label('Harga per bulan')->money('IDR', locale: 'id'),
            IconColumn::make('is_active')->label('Tersedia')->boolean(),
        ])
            ->recordActions([
                EditAction::make()->label('Ubah'),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageSubscriptionPlans::route('/')];
    }
}
