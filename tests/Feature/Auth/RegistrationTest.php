<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_binusian_users_can_register(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'is_binusian' => '1',
            'binus_batch' => 'B28',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'test@example.com',
            'is_binusian' => true,
            'binus_batch' => 'B28',
        ]);
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_non_binusian_users_can_register_without_a_batch(): void
    {
        $this->post('/register', [
            'name' => 'Guest User',
            'email' => 'guest@example.com',
            'is_binusian' => '0',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertRedirect(route('dashboard', absolute: false));

        $this->assertDatabaseHas('users', [
            'email' => 'guest@example.com',
            'is_binusian' => false,
            'binus_batch' => null,
        ]);
    }
}
