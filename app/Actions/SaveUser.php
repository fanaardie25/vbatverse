<?php

namespace App\Actions;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SaveUser
{
    public function handle(?User $user, array $data): User
    {
        return DB::transaction(function () use ($user, $data) {
            // Serialize admin changes before rechecking the actor and last-admin rule.
            $admins = User::where('role', 'admin')->where('is_active', true)
                ->orderBy('id')->lockForUpdate()->get();
            $actor = $admins->find(Auth::id());
            abort_unless($actor, 403);

            $record = $user ? User::lockForUpdate()->findOrFail($user->id) : new User;
            Gate::forUser($actor)->authorize($user ? 'update' : 'create', $user ? $record : User::class);

            $record->fill(['name' => $data['name'], 'email' => Str::lower($data['email'])]);
            $changesCredentials = $record->isDirty('email') || filled($data['password'] ?? null);
            if ($actor->is($record) && $changesCredentials
                && ! Hash::check((string) ($data['current_password'] ?? ''), $actor->password)) {
                throw ValidationException::withMessages([
                    'data.current_password' => 'Masukkan kata sandi saat ini untuk mengubah email atau kata sandi sendiri.',
                ]);
            }

            $record->role = $data['role'];
            $record->is_active = $data['is_active'];

            if ($admins->count() === 1 && $record->is($admins->first()) && ! $record->isActiveAdmin()) {
                $field = $record->is_active ? 'role' : 'is_active';
                throw ValidationException::withMessages([
                    "data.$field" => 'Harus ada setidaknya satu admin aktif.',
                ]);
            }

            if (filled($data['password'] ?? null)) {
                $record->password = $data['password'];
            }
            if ($record->isDirty('email')) {
                $record->email_verified_at = null;
            }
            if ($user && $record->isDirty(['password', 'role', 'is_active', 'email'])) {
                $record->setRememberToken(Str::random(60));
                DB::table('sessions')->where('user_id', $record->id)->delete();
                DB::table('password_reset_tokens')->where('email', $record->getOriginal('email'))->delete();
            }

            $record->save();

            return $record;
        }, 3);
    }
}
