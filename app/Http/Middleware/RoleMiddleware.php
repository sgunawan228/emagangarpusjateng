<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, $role)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        
        // Cek kolom role di tabel users terlebih dahulu
        if (isset($user->role) && $user->role === $role) {
            return $next($request);
        }
        
        // Jika menggunakan spatie/laravel-permission dan method tersedia
        if (method_exists($user, 'hasRole') && $user->hasRole($role)) {
            return $next($request);
        }

        abort(403, 'Unauthorized');
    }
}