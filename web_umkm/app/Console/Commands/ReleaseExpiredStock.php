<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Jobs\ReleaseExpiredOrderStock;

class ReleaseExpiredStock extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'stock:release-expired';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Release reserved stock for expired pending orders (older than 24 hours)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting expired order stock release...');

        // Dispatch the job
        ReleaseExpiredOrderStock::dispatch();

        $this->info('Expired order stock release job dispatched successfully.');

        return 0;
    }
}
