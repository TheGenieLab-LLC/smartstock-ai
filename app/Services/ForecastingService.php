<?php
namespace App\Services;

use App\Models\Shop;
use App\Models\Product;
use App\Models\Forecast;
use App\Models\SalesData;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class ForecastingService
{
    private MLApiService $mlService;

    public function __construct(MLApiService $mlService)
    {
        $this->mlService = $mlService;
    }

    public function generateForecast(Product $product, int $days = 30): Collection
    {
        $cacheKey = "forecast_{$product->id}_{$days}";
        return Cache::remember($cacheKey, 3600, function () use ($product, $days) {
            // Get historical sales data
            $salesData = $this->prepareSalesData($product, 365); // 1 year of history

            if ($salesData->isEmpty()) {
                return collect();
            }
            // Call ML service for prediction
            $predictions = $this->mlService->predict($product->id, $salesData->toArray(), $days);

            // Store forecasts in database
            $forecasts = collect();
            $startDate = Carbon::now()->addDay();

            foreach ($predictions as $index => $prediction) {
                $forecastDate = $startDate->copy()->addDays($index);
                $forecastDate = Carbon::parse($forecastDate)->toDateString();
                $forecast = Forecast::updateOrCreate([
                    'shop_id' => $product->shop_id,
                    'product_id' => $product->id,
                    'forecast_date' => $forecastDate,
                ], [
                    'predicted_quantity' => max(0, round($prediction['quantity'])),
                    'confidence_lower' => max(0, round($prediction['lower_bound'])),
                    'confidence_upper' => max(0, round($prediction['upper_bound'])),
                    'model_used' => $prediction['model'],
                    'accuracy_score' => $prediction['confidence'] ?? null,
                ]);

                $forecasts->push($forecast);
            }

            return $forecasts;
        });
    }

    private function prepareSalesData(Product $product, int $days): Collection
    {
        $salesData = SalesData::where('product_id', $product->id)
            ->where('sale_date', '>=', now()->subDays($days))
            ->orderBy('sale_date')
            ->get()
            ->groupBy('sale_date')
            ->map(function ($salesByDate) {
                return [
                    'date' => $salesByDate->first()->sale_date->format('Y-m-d'),
                    'quantity' => $salesByDate->sum('quantity'),
                    'revenue' => $salesByDate->sum(fn($sale) => $sale->quantity * $sale->price),
                ];
            })
            ->values();
        return $salesData;
    }

    public function calculateReorderPoint(Product $product): array
    {
        $avgDailySales = $product->getAverageDailySales(30);
        $leadTime = 7; // Default lead time in days
        $safetyStock = $this->calculateSafetyStock($product);

        $reorderPoint = ($avgDailySales * $leadTime) + $safetyStock;

        return [
            'reorder_point' => round($reorderPoint),
            'average_daily_sales' => $avgDailySales,
            'lead_time_days' => $leadTime,
            'safety_stock' => $safetyStock,
        ];
    }

    private function calculateSafetyStock(Product $product): int
    {
        $salesData = $product->salesData()
            ->where('sale_date', '>=', now()->subDays(30))
            ->get()
            ->groupBy(fn($sale) => $sale->sale_date->format('Y-m-d'))
            ->map(fn($sales) => $sales->sum('quantity'));

        if ($salesData->isEmpty()) {
            return 0;
        }

        $mean = $salesData->avg();
        $variance = $salesData->map(fn($qty) => pow($qty - $mean, 2))->avg();
        $stdDev = sqrt($variance);

        // Safety stock = Z-score (95% service level) * std dev * sqrt(lead time)
        return round(1.65 * $stdDev * sqrt(7));
    }

    public function getProductPerformance(Shop $shop): Collection
    {
        return Product::where('shop_id', $shop->id)
            ->with(['salesData' => function ($query) {
                $query->where('sale_date', '>=', now()->subDays(30));
            }])
            ->get()
            ->map(function ($product) {
                $totalSales = $product->salesData->sum('quantity');
                $totalRevenue = $product->salesData->sum(fn($sale) => $sale->quantity * $sale->price);

                return [
                    'product_id' => $product->id,
                    'title' => $product->title,
                    'total_sales' => $totalSales,
                    'total_revenue' => $totalRevenue,
                    'avg_daily_sales' => round($totalSales / 30, 2),
                    'reorder_point' => $this->calculateReorderPoint($product),
                ];
            })
            ->sortByDesc('total_revenue')
            ->values();
    }
}
