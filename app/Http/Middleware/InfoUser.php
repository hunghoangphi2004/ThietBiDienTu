<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Cookie;

class InfoUser
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        $tokenUser = $request->cookie('tokenUser');

        if ($tokenUser) {
            $user = User::where('tokenUser', $tokenUser)
                        ->first();

            if ($user) {
                view()->share('user', $user);
            }
        }

        return $next($request);
    }
}
