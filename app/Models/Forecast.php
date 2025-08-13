<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Forecast extends Model
{
    use HasFactory;

    protected $fillable = [
        'shop_id',
        'product_id',
        'forecast_date',
        'predicted_quantity',
        'confidence_lower',
        'confidence_upper',
        'model_used',
        'accuracy_score',
    ];

    protected $casts = [
        'forecast_date' => 'date',
        'predicted_quantity' => 'integer',
        'confidence_lower' => 'integer',
        'confidence_upper' => 'integer',
        'accuracy_score' => 'decimal:2',
    ];

    public function shop(): BelongsTo
    {
        return $this->belongsTo(Shop::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function getConfidenceRange(): array
    {
        return [
            'lower' => $this->confidence_lower,
            'upper' => $this->confidence_upper,
            'spread' => $this->confidence_upper - $this->confidence_lower,
        ];
    }
}
