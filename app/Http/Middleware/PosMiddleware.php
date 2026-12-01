<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class PosMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $session = session('admin_session') ?: session('staff_session');

        if (!$session) {
            $route = $request->is('staff/*') ? 'staff.login' : 'admin.login';
            return redirect()->route($route)->with('error', 'Administrator or staff login required.');
        }

        session([
            'admin_id' => $session['id'],
            'admin_name' => $session['name'],
            'admin_email' => $session['email'],
            'admin_role' => $session['role'],
            'admin_avatar' => $session['avatar'] ?? null,
            'is_admin' => $session['role'] === 'admin',
        ]);

        return $next($request);
    }
}
