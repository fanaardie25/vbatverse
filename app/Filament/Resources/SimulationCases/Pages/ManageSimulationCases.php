<?php

namespace App\Filament\Resources\SimulationCases\Pages;

use App\Filament\Actions\TracksReviewTarget;
use App\Filament\Resources\SimulationCases\SimulationCaseResource;
use App\Models\SimulationCase;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageSimulationCases extends ManageRecords
{
    use TracksReviewTarget;

    protected static string $resource = SimulationCaseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Tambah kasus')->using(fn (array $data) => SimulationCaseResource::save(new SimulationCase, $data, $this)),
        ];
    }
}
