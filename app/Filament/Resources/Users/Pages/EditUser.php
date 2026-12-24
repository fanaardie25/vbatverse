<?php

namespace App\Filament\Resources\Users\Pages;

use App\Actions\SaveUser;
use App\Filament\Resources\Users\UserResource;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        $saved = app(SaveUser::class)->handle($record, $data);
        $record->setRawAttributes($saved->getAttributes(), true);

        return $record;
    }
}
