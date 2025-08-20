<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TestRajaOngkir extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'rajaongkir:test';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test the RajaOngkir API integration using Komerce API';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $apiKey = config('rajaongkir.api_key');
        $baseUrl = config('rajaongkir.base_url');
        
        if (empty($apiKey)) {
            $this->error('RajaOngkir API key is not set in .env file');
            $this->line('Please add the RAJAONGKIR_API_KEY to your .env file');
            return 1;
        }
        
        $this->info('Testing RajaOngkir Komerce API with key: ' . substr($apiKey, 0, 3) . '...' . substr($apiKey, -3));
        $this->line('Base URL: ' . $baseUrl);
        
        // Test city endpoint
        $this->line('Testing city endpoint...');
        try {
            $response = Http::withHeaders([
                'key' => $apiKey,
            ])->get($baseUrl . '/destination/domestic-destination', [
                'search' => 'jakarta',
                'limit' => 5,
                'offset' => 0
            ]);
            
            $responseData = $response->json();
            
            if ($response->successful() && isset($responseData['data'])) {
                $this->info('SUCCESS: City endpoint is working!');
                $cityCount = count($responseData['data'] ?? []);
                $this->line("Found {$cityCount} cities matching 'jakarta'");
                
                if ($cityCount > 0) {
                    $this->line("Cities found:");
                    foreach ($responseData['data'] as $index => $city) {
                        if ($index < 3) { // Show just first 3 cities
                            $this->line("- {$city['label']}");
                        }
                    }
                    if ($cityCount > 3) {
                        $this->line("... and " . ($cityCount - 3) . " more");
                    }
                }
            } else {
                $this->error('City endpoint failed!');
                $this->line('Response: ' . json_encode($responseData, JSON_PRETTY_PRINT));
            }
        } catch (\Exception $e) {
            $this->error('Error testing city endpoint: ' . $e->getMessage());
        }
        
        // Test cost endpoint
        $this->newLine();
        $this->line('Testing cost endpoint...');
        
        try {
            $response = Http::withHeaders([
                'key' => $apiKey,
            ])->asForm()->post($baseUrl . '/calculate/domestic-cost', [
                'origin' => config('rajaongkir.origin_city', '73273'),
                'destination' => '153', // Jakarta
                'weight' => 1000,
                'courier' => 'jne'
            ]);
            
            $responseData = $response->json();
            
            if ($response->successful() && isset($responseData['data'])) {
                $this->info('SUCCESS: Cost endpoint is working!');
                
                $results = $responseData['data'];
                if (is_array($results) && count($results) > 0) {
                    $courier = $results[0];
                    $this->line("Available services for {$courier['name']}:");
                    
                    if (isset($courier['costs']) && count($courier['costs']) > 0) {
                        foreach ($courier['costs'] as $service) {
                            $this->line("- {$service['service']}: Rp {$service['cost'][0]['value']} (estimated {$service['cost'][0]['etd']} days)");
                        }
                    } else {
                        $this->warning('No services available for this courier');
                    }
                } else {
                    $this->warning('No shipping costs returned');
                }
            } else {
                $this->error('Cost endpoint failed!');
                $this->line('Response: ' . json_encode($responseData, JSON_PRETTY_PRINT));
            }
        } catch (\Exception $e) {
            $this->error('Error testing cost endpoint: ' . $e->getMessage());
        }
        
        $this->newLine();
        $this->info('Test complete.');
        
        return 0;
    }
} 