<?php

namespace App\Filament\Resources\GctfPeople;

use App\Filament\Resources\GctfPeople\Pages\CreateGctfPerson;
use App\Filament\Resources\GctfPeople\Pages\EditGctfPerson;
use App\Filament\Resources\GctfPeople\Pages\ListGctfPeople;
use App\Filament\Resources\GctfPeople\Schemas\GctfPersonForm;
use App\Filament\Resources\GctfPeople\Tables\GctfPeopleTable;
use App\Models\GctfPerson;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class GctfPersonResource extends Resource
{
    protected static ?string $model = GctfPerson::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Gctf_Persons';

    public static function form(Schema $schema): Schema
    {
        return GctfPersonForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return GctfPeopleTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListGctfPeople::route('/'),
            'create' => CreateGctfPerson::route('/create'),
            'edit' => EditGctfPerson::route('/{record}/edit'),
        ];
    }
}
