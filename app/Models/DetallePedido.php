<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetallePedido extends Model
{
    protected $fillable = ['pedido_id', 'producto_id', 'cantidad', 'subtotal'];

    public function producto()
    {
        return $this->belongsTo(Producto::class);
    }
}
