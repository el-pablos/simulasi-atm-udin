<?php

namespace Tests\Feature;

use App\Models\Simulation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RouteTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $operator;
    protected User $pengguna;

    protected function setUp(): void
    {
        parent::setUp();

        // Create users with different roles
        $this->admin = User::factory()->create([
            'role' => 'admin',
            'email' => 'admin@test.com',
        ]);

        $this->operator = User::factory()->create([
            'role' => 'operator',
            'email' => 'operator@test.com',
        ]);

        $this->pengguna = User::factory()->create([
            'role' => 'pengguna',
            'email' => 'pengguna@test.com',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Public Routes
    |--------------------------------------------------------------------------
    */

    public function test_welcome_page_is_accessible(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
    }

    public function test_login_page_is_accessible(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
    }

    public function test_register_page_is_accessible(): void
    {
        $response = $this->get('/register');
        $response->assertStatus(200);
    }

    /*
    |--------------------------------------------------------------------------
    | Dashboard Routes
    |--------------------------------------------------------------------------
    */

    public function test_dashboard_requires_authentication(): void
    {
        $response = $this->get('/dashboard');
        $response->assertRedirect('/login');
    }

    public function test_admin_can_access_dashboard(): void
    {
        $response = $this->actingAs($this->admin)->get('/dashboard');
        $response->assertStatus(200);
    }

    public function test_operator_can_access_dashboard(): void
    {
        $response = $this->actingAs($this->operator)->get('/dashboard');
        $response->assertStatus(200);
    }

    public function test_pengguna_can_access_dashboard(): void
    {
        $response = $this->actingAs($this->pengguna)->get('/dashboard');
        $response->assertStatus(200);
    }

    /*
    |--------------------------------------------------------------------------
    | Profile Routes
    |--------------------------------------------------------------------------
    */

    public function test_profile_page_requires_authentication(): void
    {
        $response = $this->get('/profile');
        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_access_profile(): void
    {
        $response = $this->actingAs($this->pengguna)->get('/profile');
        $response->assertStatus(200);
    }

    /*
    |--------------------------------------------------------------------------
    | Simulation Routes - All Authenticated Users
    |--------------------------------------------------------------------------
    */

    public function test_simulation_index_requires_authentication(): void
    {
        $response = $this->get('/simulation');
        $response->assertRedirect('/login');
    }

    public function test_all_roles_can_access_simulation_index(): void
    {
        $response = $this->actingAs($this->admin)->get('/simulation');
        $response->assertStatus(200);

        $response = $this->actingAs($this->operator)->get('/simulation');
        $response->assertStatus(200);

        $response = $this->actingAs($this->pengguna)->get('/simulation');
        $response->assertStatus(200);
    }

    public function test_simulation_show_page_works(): void
    {
        $simulation = Simulation::factory()->create([
            'user_id' => $this->operator->id,
            'status' => Simulation::STATUS_COMPLETED,
        ]);

        $response = $this->actingAs($this->operator)->get("/simulation/{$simulation->id}");
        $response->assertStatus(200);
    }

    /*
    |--------------------------------------------------------------------------
    | Simulation Routes - Admin & Operator Only
    |--------------------------------------------------------------------------
    */

    public function test_simulation_create_requires_authentication(): void
    {
        $response = $this->get('/simulation/create');
        $response->assertRedirect('/login');
    }

    public function test_admin_can_access_simulation_create(): void
    {
        $response = $this->actingAs($this->admin)->get('/simulation/create');
        $response->assertStatus(200);
    }

    public function test_operator_can_access_simulation_create(): void
    {
        $response = $this->actingAs($this->operator)->get('/simulation/create');
        $response->assertStatus(200);
    }

    public function test_pengguna_cannot_access_simulation_create(): void
    {
        $response = $this->actingAs($this->pengguna)->get('/simulation/create');
        $response->assertStatus(403);
    }

    public function test_simulation_store_works_for_operator(): void
    {
        $response = $this->actingAs($this->operator)->post('/simulation', [
            'name' => 'Test Simulation',
            'total_customers' => 50,
            'start_hour' => 8,
            'end_hour' => 17,
            'mean_interarrival' => 15,
            'service_min' => 2,
            'service_max' => 6,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('simulations', ['name' => 'Test Simulation']);
    }

    public function test_pengguna_cannot_store_simulation(): void
    {
        $response = $this->actingAs($this->pengguna)->post('/simulation', [
            'name' => 'Test Simulation',
            'total_customers' => 50,
            'start_hour' => 8,
            'end_hour' => 17,
            'mean_interarrival' => 15,
            'service_min' => 2,
            'service_max' => 6,
        ]);

        $response->assertStatus(403);
    }

    public function test_simulation_scenario_page_works(): void
    {
        $simulation = Simulation::factory()->create([
            'user_id' => $this->operator->id,
            'status' => Simulation::STATUS_COMPLETED,
        ]);

        $response = $this->actingAs($this->operator)->get("/simulation/{$simulation->id}/scenario");
        $response->assertStatus(200);
    }

    /*
    |--------------------------------------------------------------------------
    | Admin User Management Routes
    |--------------------------------------------------------------------------
    */

    public function test_admin_users_index_requires_authentication(): void
    {
        $response = $this->get('/admin/users');
        $response->assertRedirect('/login');
    }

    public function test_admin_can_access_users_index(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/users');
        $response->assertStatus(200);
    }

    public function test_operator_cannot_access_users_index(): void
    {
        $response = $this->actingAs($this->operator)->get('/admin/users');
        $response->assertStatus(403);
    }

    public function test_pengguna_cannot_access_users_index(): void
    {
        $response = $this->actingAs($this->pengguna)->get('/admin/users');
        $response->assertStatus(403);
    }

    public function test_admin_can_access_users_create(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/users/create');
        $response->assertStatus(200);
    }

    public function test_admin_can_store_user(): void
    {
        $response = $this->actingAs($this->admin)->post('/admin/users', [
            'name' => 'New User',
            'email' => 'newuser@test.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'operator',
        ]);

        $response->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', ['email' => 'newuser@test.com']);
    }

    public function test_admin_can_access_users_show(): void
    {
        $response = $this->actingAs($this->admin)->get("/admin/users/{$this->operator->id}");
        $response->assertStatus(200);
    }

    public function test_admin_can_access_users_edit(): void
    {
        $response = $this->actingAs($this->admin)->get("/admin/users/{$this->operator->id}/edit");
        $response->assertStatus(200);
    }

    public function test_admin_can_update_user(): void
    {
        $response = $this->actingAs($this->admin)->put("/admin/users/{$this->pengguna->id}", [
            'name' => 'Updated Name',
            'email' => $this->pengguna->email,
            'role' => 'operator',
        ]);

        $response->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', [
            'id' => $this->pengguna->id,
            'name' => 'Updated Name',
            'role' => 'operator',
        ]);
    }

    public function test_admin_can_delete_user(): void
    {
        $userToDelete = User::factory()->create(['role' => 'pengguna']);

        $response = $this->actingAs($this->admin)->delete("/admin/users/{$userToDelete->id}");

        $response->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseMissing('users', ['id' => $userToDelete->id]);
    }

    public function test_admin_cannot_delete_self(): void
    {
        $response = $this->actingAs($this->admin)->delete("/admin/users/{$this->admin->id}");

        $response->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', ['id' => $this->admin->id]);
    }

    /*
    |--------------------------------------------------------------------------
    | Export & API Routes
    |--------------------------------------------------------------------------
    */

    public function test_simulation_export_works(): void
    {
        $simulation = Simulation::factory()->create([
            'user_id' => $this->operator->id,
            'status' => Simulation::STATUS_COMPLETED,
        ]);

        $response = $this->actingAs($this->operator)->get("/simulation/{$simulation->id}/export");
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/csv; charset=utf-8');
    }
}
