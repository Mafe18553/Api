<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\ColombiaService;
use App\Services\TrmService;

class IntegracionController extends Controller
{
    public function departamentos(ColombiaService $colombia)
    {
        $datos = $colombia->departamentos();
        return $datos === null ? response()->json(['mensaje' => 'El servicio de departamentos no está disponible.'], 503) : response()->json(['data' => $datos]);
    }

    public function ciudades(int $departamento, ColombiaService $colombia)
    {
        $datos = $colombia->ciudades($departamento);
        return $datos === null ? response()->json(['mensaje' => 'No fue posible consultar las ciudades.'], 503) : response()->json(['data' => $datos]);
    }

    public function trm(TrmService $trm)
    {
        $dato = $trm->actual();
        return $dato === null ? response()->json(['mensaje' => 'No fue posible consultar la TRM.'], 503) : response()->json(['data' => $dato]);
    }
}
