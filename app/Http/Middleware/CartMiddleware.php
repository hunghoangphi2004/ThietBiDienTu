<?php

namespace App\Http\Middleware;

use Illuminate\Support\Facades\Log;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Cart;
use Illuminate\Support\Facades\Cookie;

class CartMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        try {
            $cartId = $request->cookie('cartId');

            if (!$cartId) {
                $cart = Cart::create();
                Cookie::queue('cartId', $cart->id, 60 * 24 * 30);
            } else {
                $cart = Cart::with(['items.product'])->find($cartId);

                if (!$cart) {
                    $cart = Cart::create();
                    Cookie::queue('cartId', $cart->id, 60 * 24 * 365);
                }
            }

            view()->share('miniCart', $cart);

            return $next($request);
        } catch (\Exception $error) {
            Log::error('Lỗi trong CartMiddleware: ' . $error->getMessage());
            return $next($request);
        }
    }
}
