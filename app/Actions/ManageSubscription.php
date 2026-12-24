<?php

namespace App\Actions;

use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ManageSubscription
{
    public function activate(User $student, SubscriptionPlan $plan, string $operationId): Subscription
    {
        Gate::authorize('create', Subscription::class);
        if (! Str::isUuid($operationId)) {
            throw ValidationException::withMessages(['operation_id' => 'ID aktivasi tidak valid.']);
        }

        return DB::transaction(function () use ($student, $plan, $operationId) {
            $student = User::lockForUpdate()->findOrFail($student->id);
            Gate::forUser(User::sharedLock()->findOrFail(auth()->id()))->authorize('create', Subscription::class);
            $existing = Subscription::where('operation_id', $operationId)->first();
            if ($existing) {
                if ($existing->user_id !== $student->id || $existing->subscription_plan_id !== $plan->id || $existing->activated_by !== auth()->id()) {
                    throw ValidationException::withMessages(['operation_id' => 'ID aktivasi sudah digunakan.']);
                }

                return $existing;
            }
            $plan = SubscriptionPlan::sharedLock()->findOrFail($plan->id);
            if (! $student->is_active || $student->role !== 'student') {
                throw ValidationException::withMessages(['user_id' => 'Pilih siswa aktif.']);
            }
            if (! $plan->is_active) {
                throw ValidationException::withMessages(['subscription_plan_id' => 'Paket sudah tidak aktif.']);
            }
            $now = now()->startOfSecond();
            $last = $student->subscriptions()->whereNull('revoked_at')->where('ends_at', '>', $now)->latest('ends_at')->first();
            $start = $last?->ends_at ?? $now;
            $end = $start->toImmutable()->setTimezone('Asia/Jakarta')->addMonthNoOverflow()->utc();

            return $student->subscriptions()->create([
                'subscription_plan_id' => $plan->id, 'operation_id' => $operationId,
                'starts_at' => $start, 'ends_at' => $end, 'activated_by' => auth()->id(),
            ]);
        }, 3);
    }

    public function revoke(Subscription $period, string $reason): void
    {
        Gate::authorize('update', $period);
        $reason = trim($reason);
        if ($reason === '' || mb_strlen($reason) > 500) {
            throw ValidationException::withMessages(['reason' => 'Alasan wajib diisi, maksimal 500 karakter.']);
        }
        DB::transaction(function () use ($period, $reason) {
            $student = User::lockForUpdate()->findOrFail($period->user_id);
            Gate::forUser(User::sharedLock()->findOrFail(auth()->id()))->authorize('update', $period);
            $now = now();
            $remaining = $student->subscriptions()->whereNull('revoked_at')->where('ends_at', '>', $now);
            if (! (clone $remaining)->whereKey($period->id)->exists()) {
                throw ValidationException::withMessages([
                    'reason' => 'Periode ini sudah berakhir atau dicabut. Tutup formulir dan periksa periode aktif terbaru sebelum mengonfirmasi ulang.',
                ]);
            }
            $remaining->update(['revoked_at' => $now, 'revoked_by' => auth()->id(), 'reason' => $reason]);
        }, 3);
    }
}
