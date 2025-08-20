<?php


namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RajaOngkirService
{
    protected $baseUrl;
    protected $apiKey;

    public function __construct()
    {
        $this->baseUrl = config('rajaongkir.base_url');
        $this->apiKey = config('rajaongkir.api_key');
    }

    // Mendapatkan daftar destinasi domestik
    public function getDomesticDestinations()
    {
        $url = $this->baseUrl . '/destination/domestic-destination';
    Log::info('Requesting Destinations from URL: ' . $url);
    Log::info('Using API Key: ' . $this->apiKey);

    $response = Http::withHeaders([
        'x-api-key' => $this->apiKey,
    ])->get($url);

    if ($response->successful()) {
        return $response->json();
    }

    Log::error('Error in getDomesticDestinations: ' . $response->body());
    return ['error' => 'Failed to fetch destinations'];

         if ($response->successful()) {
        $data = $response->json();
        // Debugging: Lihat semua data
        dd($data);
    } else {
        // Debugging: Lihat error jika request gagal
        dd($response->status(), $response->body());
    }
    }

    // Menghitung biaya pengiriman
    public function calculateCost($data)
    {
        $response = Http::withHeaders([
            'x-api-key' => $this->apiKey,
            'Content-Type' => 'application/json',
        ])->post($this->baseUrl . '/calculate/domestic-cost', $data);

        if ($response->successful()) {
            return $response->json();
        }

        Log::error('Error in calculateCost: ' . $response->body());
        return ['error' => 'Failed to calculate shipping cost'];
    }
}