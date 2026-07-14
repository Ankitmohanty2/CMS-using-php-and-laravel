<?php

namespace Tests\Feature;

use App\Models\Deal;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CrmCoreTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);

        $this->admin = User::factory()->create([
            'email' => 'admin@test.com',
            'status' => 'active',
            'email_verified_at' => now(),
        ]);

        $this->admin->assignRole('Admin');
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_admin_can_view_dashboard(): void
    {
        $this->actingAs($this->admin)
            ->get('/dashboard')
            ->assertOk();
    }

    public function test_admin_can_create_customer(): void
    {
        $payload = [
            'name' => 'Acme Buyer',
            'email' => 'buyer@example.com',
            'phone' => '1234567890',
            'status' => 'active',
            'source' => 'website',
        ];

        $this->actingAs($this->admin)
            ->post('/customers', $payload)
            ->assertRedirect('/customers');

        $this->assertDatabaseHas('customers', ['email' => 'buyer@example.com']);
    }

    public function test_admin_can_create_lead(): void
    {
        $payload = [
            'title' => 'Website Inquiry',
            'name' => 'Jane Lead',
            'email' => 'jane@example.com',
            'source' => 'website',
            'status' => 'new',
            'score' => 50,
        ];

        $this->actingAs($this->admin)
            ->post('/leads', $payload)
            ->assertRedirect('/leads');

        $this->assertDatabaseHas('leads', ['email' => 'jane@example.com']);
    }

    public function test_admin_can_update_deal_stage(): void
    {
        $deal = Deal::factory()->create([
            'stage' => 'new',
            'owner_id' => $this->admin->id,
            'created_by' => $this->admin->id,
        ]);

        $this->actingAs($this->admin)
            ->postJson('/deals/'.$deal->id.'/stage', [
                'stage' => 'qualified',
                'order' => 1,
            ])
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('deals', [
            'id' => $deal->id,
            'stage' => 'qualified',
        ]);
    }

    public function test_api_login_returns_token(): void
    {
        $response = $this->postJson('/api/v1/auth/login', [
            'email' => $this->admin->email,
            'password' => 'password',
        ]);

        $response->assertOk()->assertJsonStructure(['token', 'user']);
    }

    public function test_inactive_user_cannot_access_dashboard(): void
    {
        $user = User::factory()->create([
            'status' => 'inactive',
            'email_verified_at' => now(),
        ]);
        $user->assignRole('Admin');

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertForbidden();
    }
}
