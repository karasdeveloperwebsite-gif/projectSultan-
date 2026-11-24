<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Unauthenticated guest visiting root route is redirected to login.
     */
    public function test_guest_is_redirected_to_login_from_root(): void
    {
        $response = $this->get('/');
        $response->assertRedirect(route('login'));
    }

    /**
     * Authenticated administrator visiting root route is redirected to admin dashboard.
     */
    public function test_authenticated_admin_is_redirected_to_dashboard_from_root(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get('/');
        $response->assertRedirect(route('admin.dashboard'));
    }
}
