<?php

namespace App\Filament\Resources\GctfPeople\Pages;

use App\Filament\Resources\GctfPeople\GctfPersonResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditGctfPerson extends EditRecord
{
    protected static string $resource = GctfPersonResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
