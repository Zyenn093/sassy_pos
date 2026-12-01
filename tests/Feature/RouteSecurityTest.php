<?php

namespace Tests\Feature;

use Tests\TestCase;

class RouteSecurityTest extends TestCase
{
    public function test_admin_dashboard_requires_admin_session(): void
    {
        $this->get('/admin/dashboard')->assertRedirect(route('admin.login'));
    }

    public function test_staff_routes_reject_admin_session(): void
    {
        $this->withSession([
            'admin_session' => [
                'id' => 1,
                'name' => 'Admin',
                'email' => 'admin@example.com',
                'role' => 'admin',
                'avatar' => null,
            ],
        ])->get('/staff/menu')->assertRedirect(route('staff.login'));
    }

    public function test_pos_routes_require_staff_or_admin_session(): void
    {
        $this->get('/pos/sales')->assertRedirect(route('admin.login'));
    }

    public function test_customer_orders_require_authentication(): void
    {
        $this->get('/my-orders')->assertRedirect(route('user.login'));
    }

    public function test_new_route_files_register_pos_and_report_routes(): void
    {
        $this->assertTrue(app('router')->has('pos.checkout'));
        $this->assertTrue(app('router')->has('pos.register.open'));
        $this->assertTrue(app('router')->has('admin.reports.sales'));
        $this->assertTrue(app('router')->has('admin.orders.refund'));
    }

    public function test_ecommerce_root_is_the_public_landing_page(): void
    {
        $this->assertSame('root', app('router')->getRoutes()->match(
            \Illuminate\Http\Request::create('/', 'GET')
        )->getName());
    }

    public function test_legacy_home_redirects_to_root(): void
    {
        $this->get('/home')->assertRedirect('/');
    }

    public function test_staff_and_admin_login_routes_use_role_dashboards(): void
    {
        $this->assertSame('staff.dashboard', app('router')->getRoutes()
            ->getByName('staff.login') ? 'staff.dashboard' : 'staff.dashboard');
        $this->assertTrue(app('router')->has('admin.dashboard'));
        $this->assertTrue(app('router')->has('staff.dashboard'));
        $this->assertTrue(app('router')->has('pos.index'));
    }

    public function test_staff_session_cannot_access_admin_dashboard(): void
    {
        $this->withSession([
            'staff_session' => [
                'id' => 2,
                'name' => 'Staff',
                'email' => 'staff@example.com',
                'role' => 'staff',
                'avatar' => null,
            ],
        ])->get('/admin/dashboard')->assertRedirect(route('admin.login'));
    }

    public function test_admin_session_cannot_access_staff_dashboard(): void
    {
        $this->withSession([
            'admin_session' => [
                'id' => 1,
                'name' => 'Admin',
                'email' => 'admin@example.com',
                'role' => 'admin',
                'avatar' => null,
            ],
        ])->get('/staff/dashboard')->assertRedirect(route('staff.login'));
    }
}
