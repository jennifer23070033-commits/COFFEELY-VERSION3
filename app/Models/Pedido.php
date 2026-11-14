<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    protected $fillable = ['nombre_alumno', 'correo_alumno', 'carrera', 'semestre', 'telefono', 'total', 'estatus'];

    public function detalles()
    {
        return $this->hasMany(DetallePedido::class);
    }
}
