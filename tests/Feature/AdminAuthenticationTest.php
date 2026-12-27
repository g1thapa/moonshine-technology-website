<?php

namespace Tests\Feature;

use App\Models\AdminUser;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_sign_in_and_open_dashboard(): void
    {
        $admin = AdminUser::create([
            'name' => 'Test Administrator',
            'email' => 'admin@example.com',
            'password' => Hash::make('A-very-long-test-password-123'),
            'is_active' => true,
        ]);

        $this->post('/admin/login', [
            'email' => $admin->email,
            'password' => 'A-very-long-test-password-123',
        ])->assertRedirect('/admin');

        $this->get('/admin')->assertOk()->assertSee('Dashboard');
    }

    public function test_inactive_admin_cannot_sign_in(): void
    {
        $admin = AdminUser::create([
            'name' => 'Disabled Administrator',
            'email' => 'disabled@example.com',
            'password' => Hash::make('A-very-long-test-password-123'),
            'is_active' => false,
        ]);

        $this->post('/admin/login', [
            'email' => $admin->email,
            'password' => 'A-very-long-test-password-123',
        ])->assertSessionHasErrors('email');
    }
}
