<?php

namespace App\Filament\Resources\User\Schemas;

use Filament\Forms\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;

class UserForm
{
    public static function configure($schema)
    {
        return $schema
            ->components([
                Select::make('id_tenant')
                    ->label('ID Tenant')
                    ->relationship('tenant', 'nombre_sucursal'),
                Select::make('id_rol')
                    ->label('ID Rol')
                    ->relationship('rol', 'rol')
                    ->prefixIcon('heroicon-o-user-circle'),
                TextInput::make('name')
                    ->label('Nombre completo')
                    ->prefixIcon('heroicon-o-user'),
                TextInput::make('email')
                    ->label('Correo electrónico')
                    ->prefixIcon('heroicon-o-at-symbol')
                    ->email(),
                TextInput::make('password')
                    ->label('Contraseña')
                    ->prefixIcon('heroicon-o-key')
                    ->password()->required()->hiddenOn('edit')
                    ->minLength(5),
                //
            ]);
    }
}
