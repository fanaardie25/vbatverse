<?php

namespace App\Filament\Actions;

use Livewire\Attributes\Locked;

trait TracksReviewTarget
{
    #[Locked]
    public ?array $reviewTarget = null;
}
