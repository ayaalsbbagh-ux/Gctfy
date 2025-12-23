<?php

namespace App\Filament\Resources\GctfPeople\Pages;

use App\Filament\Resources\GctfPeople\GctfPersonResource;
use Filament\Resources\Pages\CreateRecord;

class CreateGctfPerson extends CreateRecord
{
    protected static string $resource = GctfPersonResource::class;
}
