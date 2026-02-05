<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Servicios extends Model
{
  protected $table='servicios';
  protected $fillable = [

    'id_tenant',
    'tipo_servicio',
    'nombre_servicio',
    'imagen_servicio',
    'precio',
    'descuento',
  ];
  public function tenant()
  {
    return $this->belongsTo(Tenants::class, 'id_tenant');
  }   
}

