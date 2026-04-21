<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, $role)
    {
        // cek login
        if (!Auth::check()) {
            return redirect('/login');
        }

        // ambil user
        $user = Auth::user();

        // support multi role
        $roles = explode('|', $role);

        if (!in_array($user->role, $roles)) {
            abort(403, 'Akses ditolak');
        }

        return $next($request);
    }
}