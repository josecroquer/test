<?php

namespace App\Filament\Resources\Clientes\Schemas;

use Dom\Text;
use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;

class ClientesForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('id_tenant')
                    ->label('ID Tenant')    
                    ->relationship('tenant', 'nombre_sucursal'),
                TextInput::make('nombre_cliente')
                    ->label('Nombre Cliente')
                    ->prefixIcon('heroicon-o-user'),
                TextInput::make('apellido_cliente')
                    ->label('Apellido Cliente')
                    ->prefixIcon('heroicon-o-user'),
                TextInput::make('mail_cliente')
                    ->label('Email Cliente')
                    ->prefixIcon('heroicon-o-at-symbol'),
                TextInput::make('direccion_cliente')
                    ->label('Dirección Cliente')
                    ->prefixIcon('heroicon-o-map-pin'),
                TextInput::make('telefono_cliente')
                    ->label('Teléfono Cliente')
                    ->numeric()
                    ->prefixIcon('heroicon-o-phone'),
                
            ]);
    }
}
