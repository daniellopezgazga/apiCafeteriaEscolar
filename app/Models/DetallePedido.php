<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class DetallePedido extends Pivot
{
    protected $table = 'detalle_pedidos';

    public $incrementing = true;

    protected $fillable = [
        'pedido_id',
        'producto_id',
        'cantidad',
        'precio_unitario',
        'observaciones'
    ];

    protected $casts = [
        'cantidad' => 'integer',
        'precio_unitario' => 'decimal:2'
    ];

    public function pedido(){
        return $this->belongsTo(Pedido::class);
    }

    public function producto(){
        return $this->belongsTo(Producto::class);
    }

    public function getSubtotalAttribute(){
        return round($this->cantidad * $this->precio_unitario, 2);
    }
}
