<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Cliente;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@mafer.local'], ['name' => 'Administradora MafeR', 'password' => Hash::make('MafeR123!'), 'role' => 'admin', 'activo' => true]);
        User::updateOrCreate(['email' => 'vendedor@mafer.local'], ['name' => 'Vendedor Demo', 'password' => Hash::make('MafeR123!'), 'role' => 'vendedor', 'activo' => true]);

        $categorias = [
            'Camisetas y tops' => ['Camisetas dry-fit y tops deportivos.', 'calido'],
            'Leggings y licras' => ['Leggings de compresión para gimnasio y running.', 'templado'],
            'Pantalonetas y shorts' => ['Pantalonetas y shorts livianos.', 'calido'],
            'Buzos y chaquetas' => ['Buzos con capota y cortavientos para clima frío.', 'frio'],
            'Impermeables' => ['Chaquetas impermeables para entrenar bajo la lluvia.', 'lluvia'],
            'Accesorios' => ['Gorras, medias y complementos deportivos.', 'templado'],
        ];
        $ids = [];
        foreach ($categorias as $nombre => [$descripcion, $clima]) {
            $ids[$nombre] = Categoria::updateOrCreate(['nombre' => $nombre], ['descripcion' => $descripcion, 'clima_ideal' => $clima, 'activa' => true])->id;
        }

        $productos = [
            ['Camiseta dry-fit hombre', 'CAM-001', 'Camisetas y tops', 'M', 'Negro', 'Camiseta de secado rápido para entrenar.', 49900, 60],
            ['Camiseta dry-fit mujer', 'CAM-002', 'Camisetas y tops', 'S', 'Fucsia', 'Camiseta liviana y transpirable.', 49900, 55],
            ['Top deportivo alto impacto', 'CAM-003', 'Camisetas y tops', 'M', 'Negro', 'Top con soporte para entrenamientos intensos.', 42900, 40],
            ['Legging cintura alta compresión', 'LEG-001', 'Leggings y licras', 'M', 'Negro', 'Legging de compresión media con cintura alta.', 89900, 50],
            ['Legging estampado', 'LEG-002', 'Leggings y licras', 'S', 'Azul', 'Legging con estampado y bolsillo lateral.', 79900, 35],
            ['Pantaloneta running hombre', 'PAN-001', 'Pantalonetas y shorts', 'L', 'Gris', 'Pantaloneta liviana con bolsillo para llaves.', 54900, 45],
            ['Short ciclista mujer', 'PAN-002', 'Pantalonetas y shorts', 'M', 'Negro', 'Short ajustado tipo ciclista.', 47900, 38],
            ['Buzo con capota', 'BUZ-001', 'Buzos y chaquetas', 'L', 'Gris jaspe', 'Buzo de algodón perchado con capota.', 119900, 30],
            ['Chaqueta cortavientos', 'BUZ-002', 'Buzos y chaquetas', 'M', 'Azul', 'Chaqueta ligera cortavientos.', 139900, 25],
            ['Chaqueta impermeable running', 'IMP-001', 'Impermeables', 'L', 'Amarillo', 'Impermeable con costuras selladas y reflectivos.', 159900, 18],
            ['Gorra deportiva', 'ACC-001', 'Accesorios', 'Única', 'Negro', 'Gorra ajustable de secado rápido.', 29900, 70],
            ['Medias deportivas x3', 'ACC-002', 'Accesorios', 'Única', 'Blanco', 'Paquete de tres pares de medias deportivas.', 24900, 90],
        ];
        foreach ($productos as [$nombre, $sku, $categoria, $talla, $color, $descripcion, $precio, $stock]) {
            Producto::updateOrCreate(['sku' => $sku], [
                'nombre' => $nombre, 'categoria_id' => $ids[$categoria], 'talla' => $talla, 'color' => $color,
                'descripcion' => $descripcion, 'precio_cop' => $precio, 'stock' => $stock, 'activo' => true,
            ]);
        }

        $clientes = [
            ['nombre' => 'Tienda Deportiva El Campeón', 'nit_o_cedula' => '900456789-2', 'telefono' => '3001234567', 'departamento' => 'Bogotá D.C.', 'ciudad' => 'Bogotá', 'direccion' => 'Carrera 13 # 45-20'],
            ['nombre' => 'Gimnasio Fit Zone', 'nit_o_cedula' => '901234567-8', 'telefono' => '3109876543', 'departamento' => 'Antioquia', 'ciudad' => 'Medellín', 'direccion' => 'Calle 10 # 34-15'],
            ['nombre' => 'Boutique Active Girl', 'nit_o_cedula' => '1023456789', 'telefono' => '3205551234', 'departamento' => 'Valle del Cauca', 'ciudad' => 'Cali', 'direccion' => 'Avenida 6N # 25-40'],
        ];
        foreach ($clientes as $cliente) { Cliente::updateOrCreate(['nit_o_cedula' => $cliente['nit_o_cedula']], $cliente); }
    }
}
