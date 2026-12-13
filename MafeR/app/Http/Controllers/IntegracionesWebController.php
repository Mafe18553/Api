<?php

namespace App\Http\Controllers;

use App\Services\ClimaService;
use App\Services\ColombiaService;
use App\Services\TrmService;

class IntegracionesWebController extends Controller
{
    public function __invoke(ColombiaService $colombia, TrmService $trm, ClimaService $clima)
    {
        return view('integraciones.index', [
            'departamentos' => $colombia->departamentos(),
            'trm' => $trm->actual(),
            'clima' => $clima->porCiudad('Bogotá'),
        ]);
    }
}
