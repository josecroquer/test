<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ventas extends Model
{
  protected $table='ventas';
  protected $fillable = [
    'id_tenant',
    'id_user',
    'id_servicio',
    'id_cliente',
    'total_venta',
  ];
    //
  public function tenant() // 
  {
    return $this->belongsTo(Tenants::class, 'id_tenant');
  }  
  public function user() // una venta pertenece a solo un usuario
  {
    return $this->belongsTo(User::class, 'id_user');
  }
  public function servicio() // una venta pertenece a varios un servicio
  {
    return $this->belongsTo(Servicios::class, 'id_servicio');
  }  
  public function cliente() // una venta pertenece a un cliente
  {
    return $this->belongsTo(Clientes::class, 'id_cliente'); 
  }
}