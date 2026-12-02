<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    const PENDIENTE = 'pendiente';
    const ENTREGADO = 'entregado';

    protected $fillable = [
        'cliente_id',
        'fecha',
        'estado'
    ];

    public function cliente(){
        return $this->belongsTo(Cliente::class);
    }

    public function productos(){
        return $this->belongsToMany(Producto::class, 'detalle_pedidos')
            ->using(DetallePedido::class)
            ->withPivot('id', 'cantidad', 'precio_unitario', 'observaciones')
            ->withTimestamps();
    }

    public function detalles(){
        return $this->hasMany(DetallePedido::class);
    }
}
