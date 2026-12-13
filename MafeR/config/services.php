<?php

return [
    'colombia' => ['url' => env('API_COLOMBIA_URL', 'https://api-colombia.com/api/v1')],
    'trm' => ['url' => env('API_TRM_URL', 'https://www.datos.gov.co/resource/32sa-8pi3.json')],
    'clima' => [
        'url' => env('API_CLIMA_URL', 'https://api.open-meteo.com/v1/forecast'),
        'geocoding_url' => env('API_GEOCODING_URL', 'https://geocoding-api.open-meteo.com/v1/search'),
    ],
];
