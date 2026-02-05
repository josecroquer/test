<?php

namespace App\Filament\Resources\Roles\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;


class RolesForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('rol')
                    ->label('tipo de rol')
                    ->prefixIcon('heroicon-o-question-mark-circle'),
                //
            ]);
    }
}
