<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Producto::insert([
            ['nombre' => 'Café Americano', 'descripcion' => 'Café de grano recién molido de tamaño mediano', 'precio' => 35.00, 'categoria' => 'desayunos', 'disponible' => true],
            ['nombre' => 'Panini de Jamón y Queso', 'descripcion' => 'Panini a la plancha con queso derretido y jamón de pavo sobre pan integral', 'precio' => 75.00, 'categoria' => 'desayunos', 'disponible' => true],
            ['nombre' => 'Huevo al gusto', 'descripcion' => 'Huevos revueltos acompañados de jamón y frijol con salsa de tomate', 'precio' => 100.00, 'categoria' => 'desayunos', 'disponible' => true],
            ['nombre' => 'Coca Cola 600ml', 'descripcion' => 'Refresco frío de 600ml', 'precio' => 22.00, 'categoria' => 'bebidas', 'disponible' => true],
            ['nombre' => 'Sabritas Originales', 'descripcion' => 'Papas fritas clásicas 45g', 'precio' => 20.00, 'categoria' => 'snacks', 'disponible' => true],
            ['nombre' => 'Galletas Chispas', 'descripcion' => 'Paquete de galletas con chispas de chocolate', 'precio' => 18.00, 'categoria' => 'dulces', 'disponible' => true],
        ]);
    }
}
