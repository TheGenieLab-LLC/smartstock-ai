<?php
namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Support\Facades\Log;

class MLApiService
{
    private Client $client;
    private string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = config('services.ml_api.url', 'http://localhost:8001');
        $this->client = new Client([
            'base_uri' => $this->baseUrl,
            'timeout' => 60,
            'headers' => [
                'Content-Type' => 'application/json',
                'Authorization' => 'Bearer ' . config('services.ml_api.token'),
            ],
        ]);
    }

    public function predict(int $productId, array $salesData, int $days): array
    {
        try {
            $response = $this->client->post('/api/ml/predict', [
                'json' => [
                    'product_id' => $productId,
                    'sales_data' => $salesData,
                    'forecast_days' => $days,
                    'model_type' => 'ensemble', // Use ensemble by default
                ]
            ]);

            $result = json_decode($response->getBody(), true);
            return $result['predictions'] ?? [];
        } catch (RequestException $e) {
            Log::error('ML API Prediction Error', [
                'product_id' => $productId,
                'error' => $e->getMessage(),
            ]);

            // Fallback to simple moving average
            return $this->fallbackPrediction($salesData, $days);
        }
    }

    public function trainModel(int $shopId, array $trainingData): bool
    {
        try {
            $this->client->post('/api/ml/train', [
                'json' => [
                    'shop_id' => $shopId,
                    'training_data' => $trainingData,
                ]
            ]);

            return true;
        } catch (RequestException $e) {
            Log::error('ML API Training Error', [
                'shop_id' => $shopId,
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }

    private function fallbackPrediction(array $salesData, int $days): array
    {
        if (empty($salesData)) {
            return array_fill(0, $days, [
                'quantity' => 0,
                'lower_bound' => 0,
                'upper_bound' => 0,
                'model' => 'fallback',
                'confidence' => 0.5,
            ]);
        }

        // Simple 7-day moving average
        $recentSales = array_slice($salesData, -7);
        $avgSales = array_sum(array_column($recentSales, 'quantity')) / count($recentSales);

        return array_fill(0, $days, [
            'quantity' => $avgSales,
            'lower_bound' => $avgSales * 0.8,
            'upper_bound' => $avgSales * 1.2,
            'model' => 'moving_average',
            'confidence' => 0.6,
        ]);
    }
}
