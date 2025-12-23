<?php

namespace App\Filament\Resources\GctfEmployees;

use BackedEnum;
use Filament\Tables\Table;
use App\Models\GctfEmployee;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Forms\Components\TextInput;
use App\Filament\Resources\GctfEmployees\Pages\EditGctfEmployee;
use App\Filament\Resources\GctfEmployees\Pages\ListGctfEmployees;
use App\Filament\Resources\GctfEmployees\Pages\CreateGctfEmployee;
use App\Filament\Resources\GctfEmployees\Schemas\GctfEmployeeForm;
use App\Filament\Resources\GctfEmployees\Tables\GctfEmployeesTable;

class GctfEmployeeResource extends Resource
{
    protected static ?string $model = GctfEmployee::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Gctf_Employes';

    public static function form(Schema $schema): Schema
    {
        return $schema
        ->schema([
            // هنا توضع جميع الحقول للنموذج
            TextInput::make('ename')  // ← اسم العمود في قاعدة البيانات
                ->label('اسم الموظف')
                ->default('موظف جديد')  // ← التسمية التي تظهر للمستخدم
                ->required()          // ← يجعل الحقل مطلوباً
                ->maxLength(100),     // ← الحد الأقصى للأحرف
                TextInput::make('elastname')  // ← اسم العمود في قاعدة البيانات
                ->label('الكنية')
                ->maxLength(100), 
           
              ]);
    }

    public static function table(Table $table): Table
    {
        return GctfEmployeesTable::configure($table);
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
            'index' => ListGctfEmployees::route('/'),
            'create' => CreateGctfEmployee::route('/create'),
            'edit' => EditGctfEmployee::route('/{record}/edit'),
        ];
    }
}
