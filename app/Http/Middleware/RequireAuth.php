<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Account;
use App\Models\Role;

class RequireAuth
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->cookie('token')) {
            return redirect('/admin/auth/login');
        }

        $user = Account::where('token', $request->cookie('token'))
            ->where('deleted', false)
            ->first();

        if (!$user) {
            return redirect('/admin/auth/login');
        }

        $role = Role::where('id', $user->role_id)
            ->select('id', 'title', 'permissions')
            ->first();

        view()->share('user', $user);
        view()->share('role', $role);

        $request->merge([
            'currentUser' => $user,
            'currentRole' => $role
        ]);

        return $next($request);
    }
}