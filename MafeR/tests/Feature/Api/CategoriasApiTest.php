<?php

namespace Tests\Feature\Api;

use App\Models\Categoria;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CategoriasApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_categorias_requiere_token(): void
    {
        $this->getJson('/api/categorias')->assertUnauthorized();
    }

    public function test_crear_categoria_devuelve_201_y_valida_con_422(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/categorias', ['nombre' => 'Camisetas y tops', 'clima_ideal' => 'calido'])
            ->assertCreated()->assertJsonPath('data.nombre', 'Camisetas y tops');
        $this->postJson('/api/categorias', ['nombre' => 'Camisetas y tops', 'clima_ideal' => 'calido'])->assertUnprocessable();
        $this->postJson('/api/categorias', ['nombre' => 'Otra', 'clima_ideal' => 'nieve'])->assertUnprocessable();
    }

    public function test_no_se_elimina_una_categoria_con_productos(): void
    {
        Sanctum::actingAs(User::factory()->create());
        $categoria = Categoria::create(['nombre' => 'Accesorios', 'clima_ideal' => 'templado']);
        Producto::create(['nombre' => 'Gorra', 'sku' => 'ACC-T', 'categoria_id' => $categoria->id, 'precio_cop' => 29900, 'stock' => 5, 'activo' => true]);

        $this->deleteJson("/api/categorias/{$categoria->id}")->assertStatus(409);
    }

    public function test_reporte_de_inventario_calcula_el_valor(): void
    {
        Sanctum::actingAs(User::factory()->create());
        Producto::create(['nombre' => 'Gorra', 'sku' => 'ACC-R', 'precio_cop' => 10000, 'stock' => 3, 'activo' => true]);

        $this->getJson('/api/reportes/inventario')->assertOk()
            ->assertJsonPath('data.unidades_en_stock', 3)
            ->assertJsonPath('data.valor_inventario_cop', 30000)
            ->assertJsonCount(1, 'data.bajo_stock');
    }
}
