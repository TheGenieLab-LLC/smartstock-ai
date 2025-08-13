<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'shop_id',
        'shopify_id',
        'title',
        'product_type',
        'vendor',
        'tags',
        'price',
        'status',
    ];

    protected $casts = [
        'shopify_id' => 'integer',
        'price' => 'decimal:2',
    ];

    public function shop()
    {
        return $this->belongsTo(Shop::class);
    }

    public function salesData()
    {
        return $this->hasMany(SalesData::class);
    }

    public function forecasts()
    {
        return $this->hasMany(Forecast::class);
    }

    public function getTagsArray()
    {
        return $this->tags ? explode(',', $this->tags) : [];
    }

    public function getTotalSales(int $days = 30)
    {
        return $this->salesData()
            ->where('sale_date', '>=', now()->subDays($days))
            ->sum('quantity');
    }

    public function getAverageDailySales(int $days = 30)
    {
        $totalSales = $this->getTotalSales($days);
        return round($totalSales / $days, 2);
    }
}
