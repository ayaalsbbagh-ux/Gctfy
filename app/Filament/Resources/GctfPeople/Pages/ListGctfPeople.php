<?php

namespace App\Filament\Resources\GctfPeople\Pages;

use App\Filament\Resources\GctfPeople\GctfPersonResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListGctfPeople extends ListRecords
{
    protected static string $resource = GctfPersonResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
