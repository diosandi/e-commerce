<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Raja Ongkir API Key
    |--------------------------------------------------------------------------
    |
    | Specify your Raja Ongkir API key here
    |
    */
    'api_key' => env('RAJAONGKIR_API_KEY', ''),
    
    /*
    |--------------------------------------------------------------------------
    | Raja Ongkir Default City Origin
    |--------------------------------------------------------------------------
    |
    | Default city ID for origin (73273 for Komerce RajaOngkir API)
    |
    */
    'origin_city' => env('RAJAONGKIR_ORIGIN_CITY', '73274'),
    
    /*
    |--------------------------------------------------------------------------
    | Raja Ongkir API Type
    |--------------------------------------------------------------------------
    |
    | Specify your Raja Ongkir account type: starter, basic, or pro
    |
    */
    'api_type' => env('RAJAONGKIR_API_TYPE', 'komerce'),
    
    /*
    |--------------------------------------------------------------------------
    | Raja Ongkir Base URL
    |--------------------------------------------------------------------------
    |
    | Base URL for Komerce RajaOngkir API
    |
    */
    'base_url' => env('RAJAONGKIR_BASE_URL', 'https://rajaongkir.komerce.id/api/v1'),
    // 'endpoints' => [
    //     'domestic_destination' => '/destination/domestic-destination',
    //     'calculate_cost' => '/calculate/domestic-cost',
    // ],
];