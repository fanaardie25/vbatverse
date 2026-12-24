<?php

namespace App\Filament\Resources\Quizzes\Pages;

use App\Filament\Actions\TracksReviewTarget;
use App\Filament\Resources\Quizzes\QuizResource;
use App\Models\Quiz;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageQuizzes extends ManageRecords
{
    use TracksReviewTarget;

    protected static string $resource = QuizResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Tambah kuis')->using(fn (array $data) => QuizResource::save(new Quiz, $data, $this)),
        ];
    }
}
