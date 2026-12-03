<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Role::firstOrCreate(['name' => 'wisatawan']);
    }

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
        $response->assertSee('id="register-form"', false);
        $response->assertSee('id="error-register-name"', false);
        $response->assertSee('id="error-register-email"', false);
        $response->assertSee('id="error-register_no_telepon"', false);
        $response->assertSee('id="error-register-alamat"', false);
        $response->assertSee('id="error-register-password"', false);
        $response->assertSee('id="error-register-password-confirmation"', false);
    }

    public function test_new_users_can_register_with_valid_08_or_62_phone(): void
    {
        $response = $this->post('/register', [
            'form_type' => 'register',
            'name' => 'Budi Santoso',
            'email' => 'budi.santoso@gmail.com',
            'no_telepon' => '081234567890',
            'alamat' => 'Jl. Malioboro No. 10, Yogyakarta',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));

        $this->post('/logout');

        $response62 = $this->post('/register', [
            'form_type' => 'register',
            'name' => 'Siti Aminah',
            'email' => 'siti.aminah@gmail.com',
            'no_telepon' => '628123456789012',
            'alamat' => 'Sleman, Yogyakarta',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $this->assertAuthenticated();
        $response62->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_whitespace_only_fields_are_rejected(): void
    {
        $response = $this->from('/register')->post('/register', [
            'form_type' => 'register',
            'name' => '   ',
            'email' => '   ',
            'no_telepon' => '   ',
            'alamat' => '   ',
            'password' => '        ',
            'password_confirmation' => '        ',
        ]);

        $response->assertRedirect('/register');
        $response->assertSessionHasErrors(['name', 'email', 'no_telepon', 'alamat', 'password']);
    }

    public function test_strict_name_email_phone_and_password_rules(): void
    {
        User::factory()->create([
            'email' => 'terdaftar@gmail.com',
            'no_telepon' => '081234567899',
        ]);

        // Nama < 3 karakter & mengandung angka, email bukan @gmail.com, telepon tidak diawali 08/62, password < 8
        $response = $this->from('/register')->post('/register', [
            'form_type' => 'register',
            'name' => 'Ab1',
            'email' => 'user@yahoo.com',
            'no_telepon' => '02112345678',
            'alamat' => 'Yogyakarta',
            'password' => '1234567',
            'password_confirmation' => '12345678',
        ]);

        $response->assertRedirect('/register');
        $response->assertSessionHasErrors([
            'name',
            'email',
            'no_telepon',
            'password',
            'password_confirmation',
        ]);

        // Pastikan old input (kecuali password) dipertahankan
        $this->assertSame('Ab1', session()->getOldInput('name'));
        $this->assertSame('user@yahoo.com', session()->getOldInput('email'));
        $this->assertSame('02112345678', session()->getOldInput('no_telepon'));
        $this->assertSame('Yogyakarta', session()->getOldInput('alamat'));
        $this->assertNull(session()->getOldInput('password'));
        $this->assertNull(session()->getOldInput('password_confirmation'));

        // Email & nomor telepon yang sudah terdaftar harus ditolak
        $duplicate = $this->from('/register')->post('/register', [
            'form_type' => 'register',
            'name' => 'Andi Wijaya',
            'email' => 'terdaftar@gmail.com',
            'no_telepon' => '081234567899',
            'alamat' => 'Yogyakarta',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $duplicate->assertSessionHasErrors(['email', 'no_telepon']);
    }
}
