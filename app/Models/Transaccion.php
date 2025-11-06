<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaccion extends Model {
  protected $table = 'transacciones';
  protected $fillable = ['cuenta_id','categoria_id','tipo','monto','fecha','descripcion','creado_por'];
  public function cuenta() { return $this->belongsTo(Cuenta::class); }
  public function categoria() { return $this->belongsTo(Categoria::class); }
}
