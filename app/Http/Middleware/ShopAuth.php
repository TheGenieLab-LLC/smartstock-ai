<?php
namespace App\Http\Middleware;

use Closure;
use App\Models\Shop;

class ShopAuth
{
    public function handle($request, Closure $next)
    {
        $shop = Shop::first();
        if (!$shop || !$shop->access_token) {
            return redirect('/install?shop=' . $request->get('shop'));
        }
        return $next($request);
    }
}
