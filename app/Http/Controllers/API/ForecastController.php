<?php
namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Shop;
use App\Models\Product;
use App\Models\Forecast;
use App\Services\ForecastingService;
use App\Jobs\GenerateForecastsJob;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Carbon\Carbon;

class ForecastController extends Controller
{
    public function __construct(
        private ForecastingService $forecastingService
    ) {}

    public function index(Request $request): JsonResponse
    {
        //$shop = $request->user(); // Assuming authenticated shop model
        $shop = Shop::where("shop_domain",$request->get('shop'))->first();
        $forecasts = Forecast::where('shop_id', $shop->id)
            ->with('product')
            ->when($request->product_id, fn($query) => $query->where('product_id', $request->product_id))
            ->when($request->date_from, fn($query) => $query->where('forecast_date', '>=', $request->date_from))
            ->when($request->date_to, fn($query) => $query->where('forecast_date', '<=', $request->date_to))
            ->orderBy('forecast_date')
            ->paginate($request->per_page ?? 50);

        return response()->json([
            'success' => true,
            'data' => $forecasts,
        ]);
    }

    public function show(Request $request, int $productId): JsonResponse
    {
        //$shop = $request->user();
        $shop = Shop::where("shop_domain",$request->get('shop'))->first();
        $product = Product::where('shop_id', $shop->id)
            ->where('id', $productId)
            ->firstOrFail();

        $forecasts = $product->forecasts()
            ->where('forecast_date', '>=', now())
            ->orderBy('forecast_date')
            ->limit(30)
            ->get();

        $reorderPoint = $this->forecastingService->calculateReorderPoint($product);

        return response()->json([
            'success' => true,
            'data' => [
                'product' => $product,
                'forecasts' => $forecasts,
                'reorder_point' => $reorderPoint,
                'current_trend' => $this->calculateTrend($product),
            ],
        ]);
    }

    public function generate(Request $request): JsonResponse
    {
        $request->validate([
            'product_id' => 'nullable|integer|exists:products,id',
            'days' => 'integer|min:7|max:365',
        ]);

        //$shop = $request->user();
        $shop = Shop::where("shop_domain",$request->get('shop'))->first();
        // Check plan limits
        $maxDays = $shop->canAccessFeature('long_term_forecasts') ? 365 : 30;
        $days = min($request->days ?? 30, $maxDays);

        // Queue forecast generation
        GenerateForecastsJob::dispatch($shop, $request->product_id);

        return response()->json([
            'success' => true,
            'message' => 'Forecast generation queued successfully',
            'estimated_completion' => now()->addMinutes(5),
        ]);
    }

    public function analytics(Request $request): JsonResponse
    {
        //$shop = $request->user();
        $shop = Shop::where("shop_domain",$request->get('shop'))->first();
        $performance = $this->forecastingService->getProductPerformance($shop);

        $analytics = [
            'total_products' => $shop->products()->count(),
            'products_needing_restock' => $this->getProductsNeedingRestock($shop),
            'top_performers' => $performance->take(10),
            'forecast_accuracy' => $this->calculateForecastAccuracy($shop),
        ];

        return response()->json([
            'success' => true,
            'data' => $analytics,
        ]);
    }

    private function calculateTrend(Product $product): string
    {
        $recent = $product->getAverageDailySales(7);
        $previous = $product->salesData()
                ->whereBetween('sale_date', [now()->subDays(14), now()->subDays(7)])
                ->sum('quantity') / 7;

        if ($previous == 0) return 'stable';

        $change = (($recent - $previous) / $previous) * 100;

        if ($change > 10) return 'increasing';
        if ($change < -10) return 'decreasing';
        return 'stable';
    }

    private function getProductsNeedingRestock(Shop $shop): int
    {
        return Product::where('shop_id', $shop->id)
            ->get()
            ->filter(function ($product) {
                $reorderPoint = $this->forecastingService->calculateReorderPoint($product);
                $currentStock = 100; // This would come from inventory API
                return $currentStock <= $reorderPoint['reorder_point'];
            })
            ->count();
    }

    private function calculateForecastAccuracy(Shop $shop): float
    {
        $forecasts = Forecast::where('shop_id', $shop->id)
            ->where('forecast_date', '<', now())
            ->where('forecast_date', '>=', now()->subDays(30))
            ->with('product.salesData')
            ->get();

        if ($forecasts->isEmpty()) return 0;

        $accuracySum = 0;
        $validForecasts = 0;

        foreach ($forecasts as $forecast) {
            $actualSales = $forecast->product->salesData()
                ->where('sale_date', $forecast->forecast_date)
                ->sum('quantity');

            if ($forecast->predicted_quantity > 0) {
                $accuracy = 1 - abs($actualSales - $forecast->predicted_quantity) / $forecast->predicted_quantity;
                $accuracySum += max(0, $accuracy);
                $validForecasts++;
            }
        }

        return $validForecasts > 0 ? round(($accuracySum / $validForecasts) * 100, 2) : 0;
    }
}
