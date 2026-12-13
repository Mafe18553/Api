<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

/**
 * Consume Open-Meteo (gratuita, sin llave): primero busca las coordenadas de la ciudad
 * (geocodificación) y luego consulta el clima actual en esas coordenadas.
 */
class ClimaService
{
    /** Códigos WMO de lluvia, llovizna, chubascos y tormenta. */
    private const CODIGOS_LLUVIA = [51, 53, 55, 56, 57, 61, 63, 65, 66, 67, 80, 81, 82, 95, 96, 99];

    /**
     * @return array|null null = servicio no disponible; [] = ciudad no encontrada.
     */
    public function porCiudad(string $ciudad): ?array
    {
        $clave = 'mafer.clima.'.md5(mb_strtolower(trim($ciudad)));

        return Cache::remember($clave, now()->addMinutes(10), function () use ($ciudad) {
            try {
                $geo = Http::acceptJson()->timeout(10)->get(config('services.clima.geocoding_url'), [
                    'name' => $ciudad, 'count' => 1, 'language' => 'es', 'countryCode' => 'CO', 'format' => 'json',
                ]);
                if ($geo->failed()) return null;

                $lugar = $geo->json('results.0');
                if (!is_array($lugar) || !isset($lugar['latitude'], $lugar['longitude'])) return [];

                $clima = Http::acceptJson()->timeout(10)->get(config('services.clima.url'), [
                    'latitude' => $lugar['latitude'], 'longitude' => $lugar['longitude'], 'current_weather' => 'true',
                ]);
                if ($clima->failed()) return null;

                $actual = $clima->json('current_weather');
                if (!is_array($actual) || !isset($actual['temperature'])) return null;

                return [
                    'ciudad' => $lugar['name'] ?? $ciudad,
                    'departamento' => $lugar['admin1'] ?? null,
                    'temperatura_c' => (float) $actual['temperature'],
                    'viento_kmh' => (float) ($actual['windspeed'] ?? 0),
                    'codigo_clima' => (int) ($actual['weathercode'] ?? 0),
                    'condicion' => $this->condicion((float) $actual['temperature'], (int) ($actual['weathercode'] ?? 0)),
                ];
            } catch (ConnectionException) {
                return null;
            }
        });
    }

    /** Traduce temperatura y código WMO a: lluvia, frio, templado o calido. */
    public function condicion(float $temperatura, int $codigoClima): string
    {
        if (in_array($codigoClima, self::CODIGOS_LLUVIA, true)) return 'lluvia';
        if ($temperatura <= 16) return 'frio';
        if ($temperatura >= 25) return 'calido';
        return 'templado';
    }
}
