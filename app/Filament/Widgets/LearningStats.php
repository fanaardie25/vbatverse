<?php

namespace App\Filament\Widgets;

use App\Support\LearningMetrics;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class LearningStats extends StatsOverviewWidget
{
    protected static bool $isLazy = false;

    protected static ?int $sort = -10;

    protected ?string $pollingInterval = null;

    public static function canView(): bool
    {
        return auth()->user()?->fresh()?->isActiveAdmin() ?? false;
    }

    protected function getStats(): array
    {
        abort_unless(static::canView(), 403);
        $counts = LearningMetrics::counts();

        return [
            Stat::make('Siswa aktif', $counts['students'])->icon('heroicon-o-users'),
            Stat::make('Kursus terbit', $counts['courses'])->icon('heroicon-o-book-open'),
            Stat::make('Pendaftaran kursus', $counts['enrollments'])->icon('heroicon-o-clipboard-document-list')->description('Seluruh pendaftaran tersimpan'),
            Stat::make('Siswa berlangganan', $counts['subscribers'])->icon('heroicon-o-calendar-days')->description('Akses premium aktif'),
        ];
    }
}
