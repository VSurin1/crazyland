<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HorizonDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_horizon_requires_an_admin_web_session_even_in_the_local_environment(): void
    {
        $this->app->detectEnvironment(fn () => 'local');

        $this->get('/horizon')->assertForbidden();
        $this->getJson('/horizon/api/workload')->assertForbidden();

        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin, 'customer')->get('/horizon')->assertForbidden();

        $customer = User::factory()->create();
        $this->actingAs($customer, 'web')->get('/horizon')->assertForbidden();
        $this->getJson('/horizon/api/workload')->assertForbidden();

        $this->actingAs($admin, 'web')->get('/horizon')->assertOk()->assertSee('Horizon');
        $this->get('/admin')->assertOk()->assertSee('href="/horizon"', escape: false);
    }
}
