<?php

namespace Tests\Feature\Api;

use App\Models\Categoria;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ClimaApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
    }

    public function test_clima_requiere_token(): void
    {
        $this->getJson('/api/clima?ciudad=Bogota')->assertUnauthorized();
    }

    public function test_clima_recomienda_productos_segun_la_condicion(): void
    {
        Sanctum::actingAs(User::factory()->create());
        $calido = Categoria::create(['nombre' => 'Camisetas y tops', 'clima_ideal' => 'calido']);
        $frio = Categoria::create(['nombre' => 'Buzos y chaquetas', 'clima_ideal' => 'frio']);
        Producto::create(['nombre' => 'Camiseta dry-fit', 'sku' => 'CAM-W', 'categoria_id' => $calido->id, 'precio_cop' => 49900, 'stock' => 5, 'activo' => true]);
        Producto::create(['nombre' => 'Buzo con capota', 'sku' => 'BUZ-W', 'categoria_id' => $frio->id, 'precio_cop' => 119900, 'stock' => 5, 'activo' => true]);

        Http::fake([
            'geocoding-api.open-meteo.com/*' => Http::response(['results' => [['name' => 'Cali', 'admin1' => 'Valle del Cauca', 'latitude' => 3.43, 'longitude' => -76.52]]]),
            'api.open-meteo.com/*' => Http::response(['current_weather' => ['temperature' => 29.0, 'windspeed' => 8.0, 'weathercode' => 1]]),
        ]);

        $this->getJson('/api/clima?ciudad=Cali')->assertOk()
            ->assertJsonPath('data.condicion', 'calido')
            ->assertJsonCount(1, 'data.recomendados')
            ->assertJsonPath('data.recomendados.0.sku', 'CAM-W');
    }

    public function test_clima_responde_503_si_el_servicio_externo_falla(): void
    {
        Sanctum::actingAs(User::factory()->create());
        Http::fake(['*' => Http::response([], 500)]);

        $this->getJson('/api/clima?ciudad=Bogota')->assertStatus(503);
    }

    public function test_clima_valida_que_se_envie_la_ciudad(): void
    {
        Sanctum::actingAs(User::factory()->create());
        $this->getJson('/api/clima')->assertUnprocessable();
    }
}
