<?php

namespace App\Filament\Resources\GctfEmployees\Pages;

use App\Filament\Resources\GctfEmployees\GctfEmployeeResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditGctfEmployee extends EditRecord
{
    protected static string $resource = GctfEmployeeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
