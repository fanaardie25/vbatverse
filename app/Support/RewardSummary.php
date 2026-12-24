<?php

namespace App\Support;

use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

final class RewardSummary
{
    public static function forStudent(User $student): array
    {
        $balance = $student->rewards()->selectRaw('COALESCE(SUM(xp),0) AS xp, COALESCE(SUM(coins),0) AS coins')->first();
        $xp = (int) $balance->xp;

        return [
            'alias' => self::alias($student->id), 'xp' => $xp, 'coins' => (int) $balance->coins,
            'level' => 1 + intdiv($xp, 100), 'remaining' => 100 - ($xp % 100), 'streak' => self::streak($student),
        ];
    }

    private static function streak(User $student): int
    {
        $today = CarbonImmutable::now('Asia/Jakarta')->startOfDay();
        $expected = $today;
        $count = 0;
        $dates = $student->activityDays()->select('activity_date')
            ->where('activity_date', '<=', $today->toDateString())->latest('activity_date')->cursor();
        foreach ($dates as $day) {
            if ($count === 0 && $day->activity_date === $today->subDay()->toDateString()) {
                $expected = $today->subDay();
            }
            if ($day->activity_date !== $expected->toDateString()) {
                break;
            }
            $count++;
            $expected = $expected->subDay();
        }

        return $count;
    }

    public static function alias(int $id): string
    {
        $tag = hash_hmac('sha256', 'leaderboard:'.$id, config('app.key'));

        return 'Teknisi '.strtoupper(substr($tag, 0, 10));
    }

    public static function leaders(): Collection
    {
        return User::query()->join('reward_grants', 'reward_grants.user_id', '=', 'users.id')
            ->where('users.role', 'student')->where('users.is_active', true)
            ->selectRaw('users.id, SUM(reward_grants.xp) AS total_xp')
            ->groupBy('users.id')->havingRaw('SUM(reward_grants.xp) > 0')
            ->orderByDesc('total_xp')->orderBy('users.id')->limit(10)->get()
            ->map(fn (User $user) => ['alias' => self::alias($user->id), 'xp' => (int) $user->total_xp]);
    }
}
