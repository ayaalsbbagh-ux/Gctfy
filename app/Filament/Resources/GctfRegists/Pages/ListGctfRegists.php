<?php

namespace App\Filament\Resources\GctfRegists\Pages;

use App\Filament\Resources\GctfRegists\GctfRegistResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListGctfRegists extends ListRecords
{
    protected static string $resource = GctfRegistResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
