<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ShippingController extends Controller
{
    // Daftar kurir yang didukung
    private $availableCouriers = [
        'jne' => 'Jalur Nugraha Ekakurir (JNE)',
        'pos' => 'POS Indonesia',
        'tiki' => 'Titipan Kilat (TIKI)',
        'jnt' => 'J&T Express',
        'sicepat' => 'SiCepat Express',
        'wahana' => 'Wahana',
        'lion' => 'Lion Parcel',
        'anteraja' => 'AnterAja',
        // Tambahkan sesuai response API Anda
    ];

    /**
     * Mendapatkan daftar kurir yang tersedia
     */
    public function getCouriers()
    {
        $couriers = [];
        foreach ($this->availableCouriers as $code => $name) {
            $couriers[] = [
                'code' => $code,
                'name' => $name
            ];
        }
        
        return response()->json($couriers);
    }

    /**
     * Mencari kota berdasarkan kata kunci
     */
    public function getKota(Request $request)
    {
        $response = Http::withHeaders([
            'key' => config('rajaongkir.api_key'),
        ])->get('https://rajaongkir.komerce.id/api/v1/destination/domestic-destination', [
            'search' => $request->search,
            'limit' => 5,
            'offset' => 0
        ]);

        if (!$response->ok()) {
            Log::error('Raja Ongkir City API Error', [
                'status' => $response->status(),
                'body' => $response->json()
            ]);
            return response()->json([], 200);
        }

        // Log successful response
        Log::info('Raja Ongkir City API Response', [
            'status' => $response->status(),
            'data' => $response->json()
        ]);

        // Return the data from the response
        if (isset($response['data'])) {
            return response()->json($response['data']);
        }
        
        return response()->json([]);
    }

    /**
     * Mengecek ongkos kirim
     */
    public function cekOngkir(Request $request)
    {
        try {
            // Validate required parameters
            $request->validate([
                'destination' => 'required',
                'weight' => 'required|numeric|min:1',
            ]);

            // Default origin from config
            $origin = config('rajaongkir.origin_city', '73273');
            
            // Gunakan kurir dari request jika ada, jika tidak gunakan nilai default
            $courier = $request->courier ?? 'jne';
            
            // Validasi kurir
            if (!array_key_exists(strtolower($courier), $this->availableCouriers) && 
                !in_array(strtolower($courier), array_keys($this->availableCouriers))) {
                return response()->json([
                    'error' => 'Kurir yang dipilih tidak tersedia. Silahkan pilih dari daftar kurir yang didukung.'
                ], 400);
            }
            
            // Log the request parameters
            Log::info('Raja Ongkir Cost Request', [
                'origin' => $origin,
                'destination' => $request->destination,
                'weight' => $request->weight,
                'courier' => $courier
            ]);

            // Make API request to Komerce RajaOngkir API
            $response = Http::withHeaders([
                'key' => config('rajaongkir.api_key'),
            ])->asForm()->post('https://rajaongkir.komerce.id/api/v1/calculate/domestic-cost', [
                'origin' => $origin,
                'destination' => $request->destination,
                'weight' => $request->weight,
                'courier' => $courier
            ]);

            // Log the response
            Log::info('Raja Ongkir Cost API Response', [
                'status' => $response->status(),
                'body' => $response->json()
            ]);

            // Check if response is successful
            if (!$response->ok()) {
                return response()->json(['error' => 'Failed to get shipping costs'], 500);
            }

            $responseData = $response->json();

            // Return the appropriate data format
            if (isset($responseData['data'])) {
                return response()->json($responseData['data']);
            } else if (isset($responseData['results'])) {
                return response()->json($responseData['results']);
            } else {
                Log::warning('Raja Ongkir: Unexpected response format', [
                    'response' => $responseData
                ]);
                
                return response()->json([
                    'error' => 'No shipping data available for the selected destination'
                ], 404);
            }
        } catch (\Exception $e) {
            Log::error('Raja Ongkir Error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'error' => 'Error fetching shipping costs: ' . $e->getMessage()
            ], 500);
        }
    }
}