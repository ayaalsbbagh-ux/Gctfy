<?php

namespace App\Filament\Resources\GctfDirectories\Pages;

use App\Filament\Resources\GctfDirectories\GctfDirectoryResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditGctfDirectory extends EditRecord
{
    protected static string $resource = GctfDirectoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
