<?php
namespace App\Jobs;

use App\Models\Shop;
use App\Models\Product;
use App\Models\SalesData;
use App\Services\ShopifyService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class SyncShopifyDataJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 300;
    public int $tries = 3;

    public function __construct(
        private Shop $shop,
        private bool $fullSync = false
    ) {}

    public function handle(): void
    {
        try {
            $shopifyService = new ShopifyService($this->shop);

            $this->syncProducts($shopifyService);
            $this->syncOrders($shopifyService);

            Log::info('Shopify data sync completed', [
                'shop' => $this->shop->shop_domain,
                'full_sync' => $this->fullSync,
            ]);
        } catch (\Exception $e) {
            Log::error('Shopify data sync failed', [
                'shop' => $this->shop->shop_domain,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    private function syncProducts(ShopifyService $shopifyService): void
    {
        $products = $shopifyService->getProducts([
            'updated_at_min' => $this->fullSync ? null : now()->subDays(1)->toISOString(),
        ]);

        foreach ($products as $productData) {
            Product::updateOrCreate([
                'shop_id' => $this->shop->id,
                'shopify_id' => $productData['id'],
            ], [
                'title' => $productData['title'],
                'product_type' => $productData['product_type'],
                'vendor' => $productData['vendor'],
                'tags' => $productData['tags'],
                'status' => $productData['status'],
            ]);
        }
    }

    private function syncOrders(ShopifyService $shopifyService): void
    {
        $orders = $shopifyService->getOrders([
            'updated_at_min' => $this->fullSync ? now()->subYear()->toISOString() : now()->subDays(1)->toISOString(),
        ]);

        foreach ($orders as $orderData) {
            foreach ($orderData['line_items'] as $lineItem) {
                $product = Product::where('shop_id', $this->shop->id)
                    ->where('shopify_id', $lineItem['product_id'])
                    ->first();

                if ($product) {
                    SalesData::updateOrCreate([
                        'shop_id' => $this->shop->id,
                        'product_id' => $product->id,
                        'order_id' => $orderData['id'],
                        'variant_id' => $lineItem['variant_id'],
                    ], [
                        'quantity' => $lineItem['quantity'],
                        'price' => $lineItem['price'],
                        'sale_date' => Carbon::parse($orderData['created_at'])->toDateString(),
                    ]);
                }
            }
        }
    }
}
