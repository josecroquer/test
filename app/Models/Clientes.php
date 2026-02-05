<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Clientes extends Model
{
  protected $table='Clientes';
  protected $fillable = [
    'id_tenant',
    'nombre_cliente',
    'apellido_cliente',
    'mail_cliente',
    'telefono_cliente',
    'direccion_cliente',
  ];

  public function tenant()
  {
    return $this->belongsTo(Tenants::class, 'id_tenant');
  }
}