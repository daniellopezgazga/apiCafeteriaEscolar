<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PedidoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('pedidos')->insert([
            'cliente_id' => 1,
            'fecha' => '2026-11-09',
            'estado' => 'pendiente',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);
        DB::table('pedidos')->insert([
            'cliente_id' => 2,
            'fecha' => '2026-11-08',
            'estado' => 'entregado',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);
        DB::table('pedidos')->insert([
            'cliente_id' => 3,
            'fecha' => '2026-11-07',
            'estado' => 'entregado',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);
    }
}
