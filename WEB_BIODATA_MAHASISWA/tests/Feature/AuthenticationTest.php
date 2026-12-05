<?php

namespace Tests\Feature;

use App\Models\Biodata;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_the_login_page(): void
    {
        $response = $this->get('/login');

        $response->assertOk();
        $response->assertSee('Masuk ke portal');
    }

    public function test_user_can_login_with_email_and_is_redirected_to_biodata(): void
    {
        $user = User::factory()->create();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('biodata.index'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_user_can_login_with_nim(): void
    {
        $user = User::factory()->create();
        Biodata::factory()->for($user)->create(['nim' => '2210101099']);

        $response = $this->post('/login', [
            'email' => '2210101099',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('biodata.index'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_invalid_credentials_return_an_error_and_keep_the_email_input(): void
    {
        $user = User::factory()->create();

        $response = $this->from('/login')->post('/login', [
            'email' => $user->email,
            'password' => 'password-yang-salah',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors([
            'email' => 'Email/NIM atau password yang Anda masukkan salah.',
        ]);
        $response->assertSessionHasInput('email', $user->email);
        $this->assertGuest();
    }

    public function test_login_requires_an_identifier_and_password(): void
    {
        $response = $this->post('/login', []);

        $response->assertSessionHasErrors(['email', 'password']);
        $this->assertGuest();
    }

    public function test_user_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('status', 'Anda telah berhasil keluar.');
        $this->assertGuest();
    }

    public function test_authenticated_user_is_redirected_away_from_the_login_page(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/login');

        $response->assertRedirect(route('home'));
    }
}
