<?php
namespace App\Services;

use App\Models\Shop;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class ShopifyService
{
    private Client $client;
    private Shop $shop;

    public function __construct(Shop $shop)
    {
        $this->shop = $shop;
        $this->client = new Client([
            'base_uri' => "https://{$shop->shop_domain}/admin/api/2023-10/",
            'headers' => [
                'X-Shopify-Access-Token' => $shop->access_token,
                'Content-Type' => 'application/json',
            ],
            'timeout' => 30,
        ]);
    }

    public function getProducts(array $params = []): array
    {
        try {
            $response = $this->client->get('products.json', [
                'query' => array_merge(['limit' => 250], $params)
            ]);

            return json_decode($response->getBody(), true)['products'] ?? [];
        } catch (RequestException $e) {
            Log::error('Shopify API Error - Products', [
                'shop' => $this->shop->shop_domain,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    public function getOrders(array $params = []): array
    {
        try {
            $defaultParams = [
                'status' => 'any',
                'limit' => 250,
                'financial_status' => 'paid',
            ];

            $response = $this->client->get('orders.json', [
                'query' => array_merge($defaultParams, $params)
            ]);

            return json_decode($response->getBody(), true)['orders'] ?? [];
        } catch (RequestException $e) {
            Log::error('Shopify API Error - Orders', [
                'shop' => $this->shop->shop_domain,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    public function getInventoryLevels(): array
    {
        try {
            $response = $this->client->get('inventory_levels.json', [
                'query' => ['limit' => 250]
            ]);

            return json_decode($response->getBody(), true)['inventory_levels'] ?? [];
        } catch (RequestException $e) {
            Log::error('Shopify API Error - Inventory', [
                'shop' => $this->shop->shop_domain,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    public function createWebhook(string $topic, string $address): bool
    {
        try {
            $this->client->post('webhooks.json', [
                'json' => [
                    'webhook' => [
                        'topic' => $topic,
                        'address' => $address,
                        'format' => 'json',
                    ]
                ]
            ]);

            return true;
        } catch (RequestException $e) {
            Log::error('Shopify Webhook Creation Failed', [
                'shop' => $this->shop->shop_domain,
                'topic' => $topic,
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }
}
