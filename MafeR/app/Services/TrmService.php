<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\ConnectionException;

class TrmService
{
    public function actual(): ?array
    {
        return Cache::remember('mafer.trm.actual', now()->addMinutes(10), function () {
            try {
                $response = Http::acceptJson()->timeout(10)->get(config('services.trm.url'), [
                    '$limit' => 1,
                    '$order' => 'vigenciadesde DESC',
                ]);
                if ($response->failed() || !is_array($response->json())) return null;
                $dato = $response->json()[0] ?? null;
                if (!$dato || !isset($dato['valor'])) return null;
                return [
                    'valor' => (float) $dato['valor'],
                    'unidad' => $dato['unidad'] ?? 'COP',
                    'vigenciadesde' => $dato['vigenciadesde'] ?? null,
                    'vigenciahasta' => $dato['vigenciahasta'] ?? null,
                ];
            } catch (ConnectionException) {
                return null;
            }
        });
    }
}
