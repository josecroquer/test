<?php

namespace App\Filament\Resources\Clientes;

use App\Filament\Resources\Clientes\Pages\CreateClientes;
use App\Filament\Resources\Clientes\Pages\EditClientes;
use App\Filament\Resources\Clientes\Pages\ListClientes;
use App\Filament\Resources\Clientes\Schemas\ClientesForm;
use App\Filament\Resources\Clientes\Tables\ClientesTable;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Models\Clientes;

class ClientesResource extends Resource
{
    protected static ?string $model = Clientes::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Clientes-Resource';

    public static function form(Schema $schema): Schema
    {
        return ClientesForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ClientesTable::configure($table);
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
            'index' => ListClientes::route('/'),
            'create' => CreateClientes::route('/create'),
            'edit' => EditClientes::route('/{record}/edit'),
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
