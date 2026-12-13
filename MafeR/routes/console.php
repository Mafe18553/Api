<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('mafer:info', function () {
    $this->info('MafeR Ropa Deportiva: backend de pedidos e inventario listo.');
})->purpose('Muestra información del proyecto');
