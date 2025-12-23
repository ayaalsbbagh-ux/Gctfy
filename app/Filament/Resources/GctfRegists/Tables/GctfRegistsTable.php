<?php

namespace App\Filament\Resources\GctfRegists\Tables;

use Filament\Tables\Table;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Actions\DeleteAction;

class GctfRegistsTable
{
    public static function table(Table $table): Table
    {
        return $table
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
                    ->label('تاريخ التسجيل')
                    ->dateTime('Y-m-d H:i')
                    ->sortable(),
            ])
            ->filters([
                
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
           
            
    }
}
