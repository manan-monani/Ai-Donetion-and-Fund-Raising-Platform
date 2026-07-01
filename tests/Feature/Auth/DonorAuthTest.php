<?php

namespace Tests\Feature\Auth;

use App\Enums\UserType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DonorAuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RoleSeeder::class);
    }

    public function test_donor_can_view_login_page()
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page->component('Guest/Pages/Login'));
    }

    public function test_donor_can_register()
    {
        $response = $this->post('/register', [
            'name' => 'Test Donor',
            'phone' => '01700000099',
            'email' => 'donor@example.com',
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('donor.dashboard'));

        $user = User::where('email', 'donor@example.com')->first();
        $this->assertTrue($user?->type === UserType::DONOR);
    }

    public function test_donor_can_login()
    {
        $user = User::factory()->create([
            'password' => bcrypt('password'),
            'type' => UserType::DONOR,
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect(route('donor.dashboard'));
    }
}
