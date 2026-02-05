<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tenants extends Model
{ 
  protected $table='tenants';  //
  protected $fillable = [
    'nombre_sucursal',
    'direccion',
  ];
  public function clientes()
  {
    return $this->hasMany(Clientes::class, 'id_tenant');
  }
}