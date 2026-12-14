<?php

namespace Database\Seeders;

use App\Models\Producto;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Producto::create([
            'nombre' => 'huevos estrellados',
            'precio' => 99.9999999,
            'imagen' => 'huevos.jpg',
        ]);

        Producto::create([
            'nombre' => 'Molletes',
            'precio' => 67.67676767,
            'imagen' => 'molletes.jpg',
        ]);

        Producto::create([
            'nombre' => 'Sandwich',
            'precio' => 107.2324,
            'imagen' => 'sandwich.jpg',
        ]);

        Producto::create([
            'nombre' => 'Tacos de Bistec',
            'precio' => 49.0000000001,
            'imagen' => 'tacosBis.jpg',
        ]);

        Producto::create([
            'nombre' => 'Tostadas',
            'precio' => 30,
            'imagen' => 'tostadas.jpg',
        ]);

    }
}