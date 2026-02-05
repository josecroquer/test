<?php

namespace App\Filament\Resources\Clientes\Tables;

use Dom\Text;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class ClientesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('tenant.nombre_sucursal')
                    ->label('ID Tenant')
                    ->searchable(),
                TextColumn::make('nombre_cliente')
                    ->label('Nombre Cliente'),
                TextColumn::make('apellido_cliente')
                    ->label('Apellido Cliente'),
                TextColumn::make('mail_cliente')
                    ->label('Email Cliente'),
                TextColumn::make('direccion_cliente')
                    ->label('Dirección Cliente'),
                TextColumn::make('telefono_cliente')
                    ->label('Teléfono Cliente'),
            ])
            ->filters([
                //TrashedFilter::make(),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
