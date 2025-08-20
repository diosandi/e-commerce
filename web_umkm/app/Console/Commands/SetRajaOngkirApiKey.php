<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class SetRajaOngkirApiKey extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'rajaongkir:set-key {key}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Set the RajaOngkir API key in the .env file';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $apiKey = $this->argument('key');
        $envFile = base_path('.env');

        if (!File::exists($envFile)) {
            $this->error('.env file not found!');
            return 1;
        }

        $envContent = File::get($envFile);

        // Check if RAJAONGKIR_API_KEY already exists
        if (preg_match('/RAJAONGKIR_API_KEY=/', $envContent)) {
            // Replace existing value
            $envContent = preg_replace(
                '/RAJAONGKIR_API_KEY=.*/',
                'RAJAONGKIR_API_KEY=' . $apiKey,
                $envContent
            );
            
            $this->info('Existing RajaOngkir API key has been updated.');
        } else {
            // Add at the end
            $envContent .= "\n# Raja Ongkir API Settings\n";
            $envContent .= "RAJAONGKIR_API_KEY=" . $apiKey . "\n";
            $envContent .= "RAJAONGKIR_ORIGIN_CITY=73273\n";
            $envContent .= "RAJAONGKIR_API_TYPE=komerce\n";
            $envContent .= "RAJAONGKIR_BASE_URL=https://rajaongkir.komerce.id/api/v1\n";
            
            $this->info('RajaOngkir API key has been added to .env file.');
        }

        File::put($envFile, $envContent);
        
        $this->line('You can now run "php artisan rajaongkir:test" to verify the API connection.');
        
        return 0;
    }
} 