<?php

namespace App\Filament\Resources\Users;

use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Filament\Resources\Users\Pages\ListUsers;
use App\Models\User;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $modelLabel = 'pengguna';

    protected static ?string $pluralModelLabel = 'Pengguna';

    protected static ?string $recordTitleAttribute = 'name';

    private const ROLES = ['admin' => 'Admin', 'student' => 'Siswa'];

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('Nama')->required()->maxLength(100),
            TextInput::make('email')->label('Alamat email')->email()->required()->maxLength(255)
                ->unique(ignoreRecord: true),
            Select::make('role')->label('Peran')->options(self::ROLES)->default('student')
                ->required()->in(array_keys(self::ROLES)),
            Toggle::make('is_active')->label('Akun aktif')->default(true)->required()->rule('boolean'),
            TextInput::make('password')->label('Kata sandi')->password()->autocomplete('new-password')
                ->required(fn (string $operation): bool => $operation === 'create')
                ->helperText('Minimal 12 karakter. Saat mengubah akun, kosongkan jika kata sandi tetap.')
                ->minLength(12)->maxLength(72)->confirmed()
                ->dehydrated(fn (?string $state): bool => filled($state)),
            TextInput::make('password_confirmation')->label('Konfirmasi kata sandi')
                ->password()->autocomplete('new-password')->dehydrated(false),
            TextInput::make('current_password')->label('Kata sandi saat ini')
                ->password()->autocomplete('current-password')
                ->visible(fn (?User $record): bool => $record?->is(auth()->user()) ?? false)
                ->helperText('Wajib untuk mengganti email atau kata sandi Anda sendiri.'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('name')->label('Nama')->searchable()->sortable(),
            TextColumn::make('email')->label('Email')->searchable(),
            TextColumn::make('role')->label('Peran')->badge()->formatStateUsing(fn (string $state) => self::ROLES[$state]),
            IconColumn::make('is_active')->label('Aktif')->boolean(),
            TextColumn::make('created_at')->label('Terdaftar')->dateTime('d/m/Y H:i', 'Asia/Jakarta')->sortable(),
        ])->filters([
            SelectFilter::make('role')->label('Peran')->options(self::ROLES),
            TernaryFilter::make('is_active')->label('Status')->trueLabel('Aktif')->falseLabel('Nonaktif'),
        ])->recordActions([EditAction::make()->label('Ubah')])->defaultSort('id', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListUsers::route('/'),
            'create' => CreateUser::route('/create'),
            'edit' => EditUser::route('/{record}/edit'),
        ];
    }
}
