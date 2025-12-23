<?php

namespace App\Filament\Resources\GctfDirectories;

use BackedEnum;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use App\Models\GctfDirectory;
use Tables\Columns\TextColumn;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Forms\Components\TextInput;
use App\Filament\Resources\GctfDirectories\Pages\EditGctfDirectory;
use App\Filament\Resources\GctfDirectories\Pages\CreateGctfDirectory;
use App\Filament\Resources\GctfDirectories\Pages\ListGctfDirectories;
use App\Filament\Resources\GctfDirectories\Schemas\GctfDirectoryForm;
use App\Filament\Resources\GctfDirectories\Tables\GctfDirectoriesTable;
use Symfony\Component\Console\Input\Input;
use Illuminate\Database\Eloquent\Builder;

class GctfDirectoryResource extends Resource
{
    protected static ?string $model = GctfDirectory::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Gctf_Directorys';
    

    public static function form(Schema $schema): Schema
    {
        return $schema
        ->schema([
            TextInput::make('dname')  
                ->label('اسم المديرية')      
                ->required()  
                ->default('مديرية')        
                ->maxLength(100),
            TextInput::make('dfloor')
                ->label('الطابق')
                ->required()
                ->maxLength(50),]);
       // return GctfDirectoryForm::configure($schema);
    }
    public static function table(Table $table): Table
    {
        return GctfDirectoriesTable::configure($table);
    }   


    

    public static function getRelations(): array
    {
        return [
            
        ];
    }
    

    public static function getPages(): array
    {
        return [
            'index' => ListGctfDirectories::route('/'),
            'create' => CreateGctfDirectory::route('/create'),
            'edit' => EditGctfDirectory::route('/{record}/edit'),
        ];
    }
    public static function getEloquentQuery(): Builder
{
    return parent::getEloquentQuery()
        ->withoutGlobalScopes()  // إذا كان هناك scopes
        ->orderBy('created_at', 'desc');  // ترتيب حسب التاريخ
}
}
