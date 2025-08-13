<?php
namespace App\Console\Commands;

use App\Models\Shop;
use App\Jobs\GenerateForecastsJob;
use Illuminate\Console\Command;

class GenerateAllForecastsCommand extends Command
{
    protected $signature = 'smartstock:generate-forecasts {shop? : Specific shop domain}';
    protected $description = 'Generate forecasts for all shops or specific shop';

    public function handle(): void
    {
        $shopDomain = $this->argument('shop');

        $query = Shop::where('is_active', true);
        if ($shopDomain) {
            $query->where('shop_domain', $shopDomain);
        }

        $shops = $query->get();

        $this->info("Generating forecasts for {$shops->count()} shops...");

        foreach ($shops as $shop) {
            GenerateForecastsJob::dispatch($shop);
            $this->line("Queued forecasts for: {$shop->shop_domain}");
        }

        $this->info('All forecast jobs queued successfully!');
    }
}
