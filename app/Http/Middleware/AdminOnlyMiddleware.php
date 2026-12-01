<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminOnlyMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $session = session('admin_session');

        if (!$session) {
            return redirect()->route('admin.login')->with('error', 'Please login as an administrator.');
        }

        if (($session['role'] ?? null) !== 'admin') {
            return redirect()->route('staff.dashboard')->with('error', 'Access denied. Administrator role required.');
        }

        session([
            'admin_id' => $session['id'],
            'admin_name' => $session['name'],
            'admin_email' => $session['email'],
            'admin_role' => 'admin',
            'admin_avatar' => $session['avatar'] ?? null,
            'is_admin' => true,
        ]);

        return $next($request);
    }
}
