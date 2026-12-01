<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class StaffMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $session = session('staff_session');

        if (!$session) {
            return redirect()->route('staff.login')->with('error', 'Please login to continue.');
        }

        if (($session['role'] ?? null) !== 'staff') {
            return redirect()->route('admin.dashboard')->with('error', 'Access denied. Staff role required.');
        }

        session([
            'admin_id' => $session['id'],
            'admin_name' => $session['name'],
            'admin_email' => $session['email'],
            'admin_role' => 'staff',
            'admin_avatar' => $session['avatar'] ?? null,
            'is_admin' => false,
        ]);

        return $next($request);
    }
}
