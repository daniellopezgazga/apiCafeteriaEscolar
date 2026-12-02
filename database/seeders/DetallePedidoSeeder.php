<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DetallePedidoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Pedido 1 (Ana): torta + refresco
        DB::table('detalle_pedidos')->insert([
            'pedido_id' => 1,
            'producto_id' => 1,
            'cantidad' => 2,
            'precio_unitario' => 35.00,
            'observaciones' => 'Sin chile',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);
        DB::table('detalle_pedidos')->insert([
            'pedido_id' => 1,
            'producto_id' => 2,
            'cantidad' => 2,
            'precio_unitario' => 18.00,
            'observaciones' => null,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);
        // Pedido 2 (Luis): café
        DB::table('detalle_pedidos')->insert([
            'pedido_id' => 2,
            'producto_id' => 3,
            'cantidad' => 1,
            'precio_unitario' => 20.00,
            'observaciones' => 'Con poca azúcar',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);
        // Pedido 3 (Carla): sándwich + café
        DB::table('detalle_pedidos')->insert([
            'pedido_id' => 3,
            'producto_id' => 4,
            'cantidad' => 1,
            'precio_unitario' => 40.50,
            'observaciones' => null,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);
        DB::table('detalle_pedidos')->insert([
            'pedido_id' => 3,
            'producto_id' => 3,
            'cantidad' => 1,
            'precio_unitario' => 20.00,
            'observaciones' => null,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);
    }
}
