<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\ConnectionException;

class ColombiaService
{
    public function departamentos(): ?array
    {
        return Cache::remember('mafer.colombia.departamentos', now()->addMinutes(10), function () {
            try {
                $response = Http::acceptJson()->timeout(10)->get(rtrim(config('services.colombia.url'), '/').'/Department');
                return $response->successful() && is_array($response->json()) ? $response->json() : null;
            } catch (ConnectionException) {
                return null;
            }
        });
    }

    public function ciudades(int $departamentoId): ?array
    {
        return Cache::remember("mafer.colombia.ciudades.{$departamentoId}", now()->addMinutes(10), function () use ($departamentoId) {
            try {
                $url = rtrim(config('services.colombia.url'), '/')."/Department/{$departamentoId}/cities";
                $response = Http::acceptJson()->timeout(10)->get($url);
                return $response->successful() && is_array($response->json()) ? $response->json() : null;
            } catch (ConnectionException) {
                return null;
            }
        });
    }
}
