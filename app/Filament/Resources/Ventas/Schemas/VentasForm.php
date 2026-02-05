<?php

namespace App\Filament\Resources\Ventas\Schemas;

use Dom\Text;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;

class VentasForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('id_tenant')
                    ->label('ID Tenant')
                    ->relationship('tenant', 'nombre_sucursal')
                    ->required(),
                Select::make('id_user')
                    ->label('ID User')
                    ->relationship('user', 'name')
                    ->default(auth()->id())
                    ->prefixIcon('heroicon-o-user-circle'),
                Select::make('id_servicio')
                    ->label('ID Servicio')
                    ->relationship('servicio', 'nombre_servicio')
                    ->prefixIcon('heroicon-o-wrench-screwdriver'),
                Select::make('id_cliente')
                    ->label('ID Cliente')
                    ->relationship('cliente', 'nombre_cliente')
                    ->prefixIcon('heroicon-o-user-group'),
                TextInput::make('total_venta')
                    ->label('Total Venta')
                    ->prefixIcon('heroicon-o-currency-dollar'),
                
                
                //
            ]);
    }
}
