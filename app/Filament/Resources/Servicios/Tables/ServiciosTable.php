<?php

namespace App\Filament\Resources\Servicios\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

use function Symfony\Component\Translation\t;

class ServiciosTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('tenant.nombre_sucursal')
                    ->label('ID Tenant')
                    ->searchable(),
                TextColumn::make('tipo_servicio')
                    ->label('Tipo Servicio'),
                TextColumn::make('nombre_servicio')
                    ->label('Nombre Servicio'),
                TextColumn::make('imagen_servicio')
                    ->label('Imagen Servicio'),
                TextColumn::make('precio')
                    ->label('Precio'),
                TextColumn::make('descuento')
                    ->label('Descuento'),
                //
            ])
            ->filters([
              //  TrashedFilter::make(),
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
