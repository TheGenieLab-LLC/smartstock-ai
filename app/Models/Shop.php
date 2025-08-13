<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Shop extends Model
{
    use HasFactory;

    protected $fillable = [
        'shop_domain',
        'access_token',
        'plan',
        'settings',
        'is_active',
        'trial_ends_at',
    ];

    protected $casts = [
        'settings' => 'array',
        'is_active' => 'boolean',
        'trial_ends_at' => 'datetime',
    ];

    protected $hidden = [
        'access_token',
    ];

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function salesData(): HasMany
    {
        return $this->hasMany(SalesData::class);
    }

    public function forecasts(): HasMany
    {
        return $this->hasMany(Forecast::class);
    }

    public function isOnTrial(): bool
    {
        return $this->trial_ends_at && $this->trial_ends_at->isFuture();
    }

    public function canAccessFeature(string $feature): bool
    {
        $planFeatures = config('plans.' . $this->plan . '.features', []);
        return in_array($feature, $planFeatures);
    }
}
