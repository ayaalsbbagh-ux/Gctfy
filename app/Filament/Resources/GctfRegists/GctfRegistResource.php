<?php

namespace App\Filament\Resources\GctfRegists;

use BackedEnum;
use App\Models\GctfRegist;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;
use App\Filament\Resources\GctfRegists\Pages\EditGctfRegist;
use App\Filament\Resources\GctfRegists\Pages\ListGctfRegists;
use App\Filament\Resources\GctfRegists\Pages\CreateGctfRegist;
use App\Filament\Resources\GctfRegists\Schemas\GctfRegistForm;
use App\Filament\Resources\GctfRegists\Tables\GctfRegistsTable;

class GctfRegistResource extends Resource
{
    protected static ?string $model = GctfRegist::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Gctf_Regists';

    public static function form(Schema $schema): Schema
    {
        return GctfRegistForm::configure($schema);
    }

    public static function table(Table $table): Table
    { return $table
        ->columns([
            \Filament\Tables\Columns\TextColumn::make('id')
                ->label('#')
                ->sortable(),
            
            \Filament\Tables\Columns\TextColumn::make('emp')
                ->label('الموظف')
                ->searchable()
                ->sortable(),
            
            \Filament\Tables\Columns\TextColumn::make('attin')
                ->label('وقت الدخول'),
            
            \Filament\Tables\Columns\TextColumn::make('attout')
                ->label('وقت الخروج'),
            
            \Filament\Tables\Columns\TextColumn::make('Gp_id')
                ->label('المجموعة'),
            
            \Filament\Tables\Columns\TextColumn::make('Gd_id')
                ->label('الدليل'),
            
            \Filament\Tables\Columns\TextColumn::make('created_at')
                ->label('تاريخ الإنشاء')
                ->dateTime()
                ->sortable(),
        ])
        ->filters([
            
        ]);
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
            'index' => ListGctfRegists::route('/'),
            'create' => CreateGctfRegist::route('/create'),
            'edit' => EditGctfRegist::route('/{record}/edit'),
        ];
    }
}
