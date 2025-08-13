<?php
namespace App\Jobs;

use App\Models\Shop;
use App\Models\Product;
use App\Services\ForecastingService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class GenerateForecastsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 600;

    public function __construct(
        private Shop $shop,
        private ?int $productId = null
    ) {}

    public function handle(ForecastingService $forecastingService): void
    {
        try {
            $query = Product::where('shop_id', $this->shop->id)
                ->where('status', 'active');

            if ($this->productId) {
                $query->where('id', $this->productId);
            }

            $products = $query->get();

            foreach ($products as $product) {
                // Generate 30-day forecast
                $forecastingService->generateForecast($product, 30);

                // For pro/enterprise plans, also generate 90-day forecasts
                if ($this->shop->canAccessFeature('long_term_forecasts')) {
                    $forecastingService->generateForecast($product, 90);
                }
            }

            Log::info('Forecasts generated successfully', [
                'shop' => $this->shop->shop_domain,
                'products_count' => $products->count(),
            ]);
        } catch (\Exception $e) {
            Log::error('Forecast generation failed', [
                'shop' => $this->shop->shop_domain,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }
}
