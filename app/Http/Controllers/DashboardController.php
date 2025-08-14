<?php
namespace App\Http\Controllers;

use App\Models\Shop;
use App\Services\ForecastingService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private ForecastingService $forecastingService
    ) {}

    public function index(Request $request): View
    {
        $shop = Shop::where("shop_domain",$request->get('shop'))->first();
        //print_r($shop);die;
        $dashboardData = [
            'total_products' => $shop->products()->count(),
            'total_forecasts' => $shop->forecasts()->where('forecast_date', '>=', now())->count(),
            'accuracy_rate' => $this->calculateOverallAccuracy($shop),
            'products_needing_attention' => $this->getProductsNeedingAttention($shop),
            'recent_forecasts' => $shop->forecasts()
                ->with('product')
                ->where('forecast_date', '>=', now())
                ->orderBy('forecast_date')
                ->limit(10)
                ->get(),
        ];

        return view('dashboard.index', compact('dashboardData'));
    }

    private function calculateOverallAccuracy(Shop $shop): float
    {
        // Similar to API method but simplified for dashboard
        return 85.2; // Placeholder
    }

    private function getProductsNeedingAttention(Shop $shop): int
    {
        return $shop->products()
            ->whereHas('forecasts', function ($query) {
                $query->where('forecast_date', '>=', now())
                    ->where('predicted_quantity', '<', 5); // Low forecast
            })
            ->count();
    }
}
