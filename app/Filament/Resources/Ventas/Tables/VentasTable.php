<?php

namespace App\Filament\Resources\Ventas\Tables;

use Dom\Text;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;


class VentasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('tenant.nombre_sucursal')
                    ->label('ID Tenant')
                    ->searchable(),
                TextColumn::make('user.name')
                    ->label('ID User'),
                TextColumn::make('servicio.nombre_servicio')
                    ->label('ID Servicio'),
                TextColumn::make('cliente.nombre_cliente')
                    ->label('ID Cliente'),
                TextColumn::make('total_venta')
                    ->label('Total Venta'),
                //
            ])
            ->filters([
             // TrashedFilter::make(),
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
