<?php

namespace App\Filament\Resources\GctfEmployees\Pages;

use App\Filament\Resources\GctfEmployees\GctfEmployeeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListGctfEmployees extends ListRecords
{
    protected static string $resource = GctfEmployeeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
