<?php
namespace App\Console\Commands;

use App\Models\Shop;
use App\Jobs\SyncShopifyDataJob;
use Illuminate\Console\Command;

class SyncAllShopsCommand extends Command
{
    protected $signature = 'smartstock:sync-all {--full : Perform full sync}';
    protected $description = 'Sync data for all active shops';

    public function handle(): void
    {
        $shops = Shop::where('is_active', true)->get();
        $fullSync = $this->option('full');

        $this->info("Starting sync for {$shops->count()} shops...");

        foreach ($shops as $shop) {
            SyncShopifyDataJob::dispatch($shop, $fullSync);
            $this->line("Queued sync for: {$shop->shop_domain}");
        }

        $this->info('All sync jobs queued successfully!');
    }
}
