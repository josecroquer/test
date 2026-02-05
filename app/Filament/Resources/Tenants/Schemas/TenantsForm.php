<?php

namespace App\Filament\Resources\Tenants\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Support\Icons\Heroicon;

class TenantsForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nombre_sucursal') //
                    ->label('Nombre de la Sucursal')
                    ->suffixIcon('heroicon-o-document-text'),

                TextInput::make('direccion') //
                    ->label('Dirección de la Sucursal')
                    ->prefixIcon('heroicon-o-map-pin'),
            ]);
    }
}
