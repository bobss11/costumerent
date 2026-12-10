<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminUserManagementTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role): User
    {
        return User::create([
            'name' => ucfirst($role).' '.uniqid(),
            'email' => $role.'-'.uniqid().'@costumerent.local',
            'password' => bcrypt('password123'),
            'role' => $role,
        ]);
    }

    public function test_admin_can_view_user_list(): void
    {
        $this->actingAs($this->user('admin'))
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('Kelola Pengguna');
    }

    public function test_staff_cannot_access_user_management(): void
    {
        $response = $this->actingAs($this->user('staff'))
            ->get(route('admin.users.index'));

        $this->assertTrue($response->isForbidden() || $response->isRedirect());
        $this->assertFalse($response->isOk());
    }

    public function test_admin_can_create_staff_account(): void
    {
        $this->actingAs($this->user('admin'))
            ->post(route('admin.users.store'), [
                'name' => 'Staf Baru',
                'email' => 'stafbaru@costumerent.local',
                'phone_number' => '081000000000',
                'role' => 'staff',
                'password' => 'password123',
            ])
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', [
            'email' => 'stafbaru@costumerent.local',
            'role' => 'staff',
        ]);
    }

    public function test_admin_can_filter_users_by_role(): void
    {
        $admin = $this->user('admin');
        $this->user('customer');

        $this->actingAs($admin)
            ->get(route('admin.users.index', ['role' => 'customer']))
            ->assertOk();
    }

    public function test_admin_cannot_delete_their_own_account(): void
    {
        $admin = $this->user('admin');

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $admin))
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }
}
