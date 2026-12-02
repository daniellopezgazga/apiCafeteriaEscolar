<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $fillable = [
        'nombre',
        'categoria',
        'precio',
        'disponible'
    ];

    protected $casts = [
        'precio' => 'decimal:2',
        'disponible' => 'boolean'
    ];

    public function pedidos(){
        return $this->belongsToMany(Pedido::class, 'detalle_pedidos')
            ->using(DetallePedido::class)
            ->withPivot('id', 'cantidad', 'precio_unitario', 'observaciones')
            ->withTimestamps();
    }
}
