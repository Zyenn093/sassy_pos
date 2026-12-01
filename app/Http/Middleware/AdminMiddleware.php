<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $isStaffRoute = $request->is('staff/*') || $request->is('staff');
        $sessionKey   = $isStaffRoute ? 'staff_session' : 'admin_session';
        $sessionData  = session($sessionKey);

        if (!$sessionData) {
            $route = $isStaffRoute ? 'staff.login' : 'admin.login';
            return redirect()->route($route)->with('error', 'Please login to continue.');
        }

        $requiredRole = $isStaffRoute ? 'staff' : 'admin';
        if (($sessionData['role'] ?? null) !== $requiredRole) {
            $route = $isStaffRoute ? 'staff.login' : 'admin.login';
            return redirect()->route($route)->with('error', 'Access denied for this account role.');
        }

        session([
            'admin_id'     => $sessionData['id'],
            'admin_name'   => $sessionData['name'],
            'admin_email'  => $sessionData['email'],
            'admin_role'   => $sessionData['role'],
            'admin_avatar' => $sessionData['avatar'] ?? null,
            'is_admin'     => $sessionData['role'] === 'admin',
        ]);

        return $next($request);
    }
}
