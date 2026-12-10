<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RegisterTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_page_renders(): void
    {
        $this->get(route('register'))
            ->assertOk()
            ->assertSee('Daftar');
    }

    public function test_customer_can_register_and_is_logged_in(): void
    {
        $response = $this->post(route('register'), [
            'name' => 'Rani Pelanggan',
            'email' => 'rani@example.com',
            'phone_number' => '081234567890',
            'identity_type' => 'KTP',
            'identity_number' => '3201234567890001',
            'address' => 'Jl. Melati No. 5',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        // New customers land on the catalogue and are authenticated.
        $response->assertRedirect(route('customer.catalog'));
        $this->assertAuthenticated();

        $user = User::where('email', 'rani@example.com')->first();
        $this->assertNotNull($user);
        $this->assertSame('customer', $user->role);
        $this->assertSame('081234567890', $user->phone_number);
        $this->assertSame('KTP', $user->identity_type);
        $this->assertTrue(Hash::check('password123', $user->password));
    }

    public function test_registration_requires_matching_password_confirmation(): void
    {
        $this->post(route('register'), [
            'name' => 'Salah Konfirmasi',
            'email' => 'salah@example.com',
            'phone_number' => '081200000000',
            'password' => 'password123',
            'password_confirmation' => 'beda12345',
        ])->assertSessionHasErrors('password');

        $this->assertDatabaseMissing('users', ['email' => 'salah@example.com']);
        $this->assertGuest();
    }

    public function test_registration_rejects_duplicate_email(): void
    {
        User::create([
            'name' => 'Sudah Ada',
            'email' => 'dupe@example.com',
            'phone_number' => '081211112222',
            'password' => bcrypt('password123'),
            'role' => 'customer',
        ]);

        $this->post(route('register'), [
            'name' => 'Pendaftar Baru',
            'email' => 'dupe@example.com',
            'phone_number' => '081233334444',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertSessionHasErrors('email');
    }
}
