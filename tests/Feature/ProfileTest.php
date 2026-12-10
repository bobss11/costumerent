<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    private function customer(): User
    {
        return User::create([
            'name' => 'Customer Demo',
            'email' => 'cust-'.uniqid().'@costumerent.local',
            'password' => bcrypt('password123'),
            'role' => 'customer',
        ]);
    }

    public function test_profile_page_renders_for_authenticated_user(): void
    {
        $this->actingAs($this->customer())
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('Profil Pengguna');
    }

    public function test_guest_cannot_access_profile(): void
    {
        $this->get(route('profile.edit'))->assertRedirect(route('login'));
    }

    public function test_user_can_update_profile_details(): void
    {
        $user = $this->customer();

        $this->actingAs($user)
            ->put(route('profile.update'), [
                'name' => 'Nama Baru',
                'email' => $user->email,
                'phone_number' => '089988887777',
                'identity_type' => 'SIM',
                'identity_number' => '1122334455',
                'address' => 'Jl. Baru No. 9',
            ])
            ->assertRedirect(route('profile.edit'));

        $user->refresh();
        $this->assertSame('Nama Baru', $user->name);
        $this->assertSame('089988887777', $user->phone_number);
        $this->assertSame('SIM', $user->identity_type);
    }

    public function test_user_can_change_password_with_correct_current_password(): void
    {
        $user = $this->customer();

        $this->actingAs($user)
            ->put(route('profile.password'), [
                'current_password' => 'password123',
                'password' => 'newpassword456',
                'password_confirmation' => 'newpassword456',
            ])
            ->assertRedirect(route('profile.edit'));

        $user->refresh();
        $this->assertTrue(Hash::check('newpassword456', $user->password));
    }

    public function test_password_change_rejects_wrong_current_password(): void
    {
        $user = $this->customer();

        $this->actingAs($user)
            ->put(route('profile.password'), [
                'current_password' => 'salahsandi',
                'password' => 'newpassword456',
                'password_confirmation' => 'newpassword456',
            ])
            ->assertSessionHasErrors('current_password');

        $user->refresh();
        $this->assertTrue(Hash::check('password123', $user->password));
    }
}
