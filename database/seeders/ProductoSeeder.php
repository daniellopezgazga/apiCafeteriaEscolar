<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('productos')->insert([
            'nombre' => 'Torta de jamón',
            'categoria' => 'Comida',
            'precio' => 35.00,
            'disponible' => true,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);
        DB::table('productos')->insert([
            'nombre' => 'Refresco de cola',
            'categoria' => 'Bebida',
            'precio' => 18.00,
            'disponible' => true,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);
        DB::table('productos')->insert([
            'nombre' => 'Café americano',
            'categoria' => 'Bebida',
            'precio' => 20.00,
            'disponible' => true,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);
        DB::table('productos')->insert([
            'nombre' => 'Sándwich de pollo',
            'categoria' => 'Comida',
            'precio' => 40.50,
            'disponible' => true,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);
        DB::table('productos')->insert([
            'nombre' => 'Galletas de avena',
            'categoria' => 'Postre',
            'precio' => 12.00,
            'disponible' => false,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);
    }
}
