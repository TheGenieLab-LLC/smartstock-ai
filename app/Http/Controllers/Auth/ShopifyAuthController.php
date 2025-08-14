<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Shop;
use Illuminate\Support\Facades\Http;

class ShopifyAuthController extends Controller
{
    public function install(Request $request)
    {
        $shop = $request->get('shop');
        if (!$shop) {
            return 'Missing shop parameter';
        }

        $redirectUri = config('app.url') . '/auth/callback';
        $scopes = env('SHOPIFY_SCOPES', 'read_products');

        $installUrl = "https://{$shop}/admin/oauth/authorize?" . http_build_query([
                'client_id'     => env('SHOPIFY_API_KEY'),
                'scope'         => $scopes,
                'redirect_uri'  => $redirectUri,
                'state'         => csrf_token(),
            ]);

        return redirect($installUrl);
    }

    public function callback(Request $request)
    {
        $shop = $request->get('shop');
        $code = $request->get('code');

        $response = Http::post("https://{$shop}/admin/oauth/access_token", [
            'client_id'     => env('SHOPIFY_API_KEY'),
            'client_secret' => env('SHOPIFY_API_SECRET'),
            'code'          => $code,
        ]);

        $data = $response->json();

        Shop::updateOrCreate(
            ['shop_domain' => $shop],
            ['access_token' => $data['access_token']]
        );

        return redirect('/');
    }
}
