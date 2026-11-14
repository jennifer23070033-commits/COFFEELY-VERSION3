<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Producto;

class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        $ahora = now();

        Producto::insert([
            ['nombre' => 'Café Americano', 'descripcion' => 'Café de grano recién molido de tamaño mediano', 'precio' => 35.00, 'categoria' => 'desayunos', 'disponible' => true, 'created_at' => $ahora, 'updated_at' => $ahora],
            ['nombre' => 'Panini de Jamón y Queso', 'descripcion' => 'Panini a la plancha con queso derretido y jamón de pavo sobre pan integral', 'precio' => 75.00, 'categoria' => 'desayunos', 'disponible' => true, 'created_at' => $ahora, 'updated_at' => $ahora],
            ['nombre' => 'Huevo al gusto', 'descripcion' => 'Huevos revueltos acompañados de jamón y frijol con salsa de tomate', 'precio' => 100.00, 'categoria' => 'desayunos', 'disponible' => true, 'created_at' => $ahora, 'updated_at' => $ahora],
            ['nombre' => 'Coca Cola 600ml', 'descripcion' => 'Refresco frío de 600ml', 'precio' => 22.00, 'categoria' => 'bebidas', 'disponible' => true, 'created_at' => $ahora, 'updated_at' => $ahora],
            ['nombre' => 'Sabritas Originales', 'descripcion' => 'Papas fritas clásicas 45g', 'precio' => 20.00, 'categoria' => 'snacks', 'disponible' => true, 'created_at' => $ahora, 'updated_at' => $ahora],
            ['nombre' => 'Galletas Chispas', 'descripcion' => 'Paquete de galletas con chispas de chocolate', 'precio' => 18.00, 'categoria' => 'dulces', 'disponible' => true, 'created_at' => $ahora, 'updated_at' => $ahora],
        ]);
    }
}
