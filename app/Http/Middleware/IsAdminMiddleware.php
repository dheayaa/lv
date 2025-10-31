<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class IsAdminMiddleware
{
    public function handle($request, Closure $next)
    {
        // Jika belum login → arahkan ke login admin
        if (!Auth::check()) {
            return redirect()->route('admin.login');
        }

        // Jika login tapi bukan admin → larang masuk
        if (!Auth::user()->is_admin) {
            return abort(403, 'Anda tidak memiliki akses sebagai admin.');
        }

        return $next($request);
    }
}
