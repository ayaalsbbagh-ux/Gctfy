<?php

namespace App\Filament\Resources\GctfDirectories\Pages;

use App\Filament\Resources\GctfDirectories\GctfDirectoryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListGctfDirectories extends ListRecords
{
    protected static string $resource = GctfDirectoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
