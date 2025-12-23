<?php

namespace App\Filament\Resources\GctfRegists\Pages;

use App\Filament\Resources\GctfRegists\GctfRegistResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditGctfRegist extends EditRecord
{
    protected static string $resource = GctfRegistResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
