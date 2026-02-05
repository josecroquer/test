<?php

namespace App\Filament\Resources\Servicios\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;

class ServiciosForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('id_tenant')
                    ->label('ID Tenant')    
                    ->relationship('tenant', 'nombre_sucursal'),
                Select::make('tipo_servicio')    
                    ->label('Tipo Servicio')
                    ->options([
                     'Lavado pesado' => 'Lavado Pesado',
                     'Lavado delicado' => 'Lavado Delicado',
                     'Lavado rapido' => 'Lavado rapido',])
                    ->prefixIcon('heroicon-o-hand-raised'),
                TextInput::make('nombre_servicio')    
                    ->label('Prenda a lavar')
                    ->prefixIcon('heroicon-o-document-text'),
                TextInput::make('imagen_servicio')    
                    ->label('Imagen Servicio')
                    ->prefixIcon('heroicon-o-photo')
                    ->nullable(),
                TextInput::make('precio')    
                    ->label('Precio')
                    ->numeric()
                    ->prefixIcon('heroicon-o-currency-dollar'),
                TextInput::make('descuento')    
                    ->label('Descuento')
                    ->nullable()
                    ->prefixIcon('heroicon-o-percent-badge'),
            ]);
    }
}
