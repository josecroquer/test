<?php

namespace App\Filament\Resources\Servicios;

use App\Filament\Resources\Servicios\Pages\CreateServicios;
use App\Filament\Resources\Servicios\Pages\EditServicios;
use App\Filament\Resources\Servicios\Pages\ListServicios;
use App\Filament\Resources\Servicios\Schemas\ServiciosForm;
use App\Filament\Resources\Servicios\Tables\ServiciosTable;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Models\Servicios;

class ServiciosResource extends Resource
{
    protected static ?string $model = Servicios::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Servicios-resource';

    public static function form(Schema $schema): Schema
    {
        return ServiciosForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ServiciosTable::configure($table);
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
            'index' => ListServicios::route('/'),
            'create' => CreateServicios::route('/create'),
            'edit' => EditServicios::route('/{record}/edit'),
        ];
    }

    //public static function getRecordRouteBindingEloquentQuery(): Builder
    //{
      //  return parent::getRecordRouteBindingEloquentQuery()
        //    ->withoutGlobalScopes([
          //      SoftDeletingScope::class,
            //]);
    //}
}
