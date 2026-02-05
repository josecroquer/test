<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class roles extends Model
{
    
  protected $table='roles';
  protected $fillable = [
    'rol',
  ];
  public function user()
  {
    return $this->hasMany(User::class, 'id_rol');
  }
}

