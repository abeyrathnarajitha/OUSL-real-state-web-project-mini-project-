<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_with_valid_data_and_password_is_hashed(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Kamal Perera',
            'email' => 'kamal@example.com',
            'password' => 'Secret1234',
            'password_confirmation' => 'Secret1234',
        ]);

        $response->assertRedirect(route('properties.index'));
        $this->assertAuthenticated();

        $user = User::where('email', 'kamal@example.com')->first();
        $this->assertNotNull($user);
        $this->assertNotEquals('Secret1234', $user->password);
        $this->assertTrue(Hash::check('Secret1234', $user->password));
    }

    public function test_registration_fails_with_existing_email(): void
    {
        User::factory()->create(['email' => 'existing@example.com']);

        $response = $this->post(route('register.store'), [
            'name' => 'Another User',
            'email' => 'existing@example.com',
            'password' => 'Secret1234',
            'password_confirmation' => 'Secret1234',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_registration_fails_with_invalid_input(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => '',
            'email' => 'not-an-email',
            'password' => '123',
            'password_confirmation' => 'mismatch',
        ]);

        $response->assertSessionHasErrors(['name', 'email', 'password']);
        $this->assertGuest();
    }

    public function test_user_can_login_with_valid_credentials(): void
    {
        $user = User::factory()->create([
            'email' => 'nimal@example.com',
            'password' => Hash::make('Password123'),
        ]);

        $response = $this->post(route('login.store'), [
            'email' => 'nimal@example.com',
            'password' => 'Password123',
        ]);

        $response->assertRedirect(route('properties.index'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_fails_with_invalid_credentials(): void
    {
        User::factory()->create([
            'email' => 'nimal@example.com',
            'password' => Hash::make('Password123'),
        ]);

        $response = $this->post(route('login.store'), [
            'email' => 'nimal@example.com',
            'password' => 'WrongPassword',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_authenticated_user_can_logout_and_cannot_access_protected_pages(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('logout'))
            ->assertRedirect(route('home'));

        $this->assertGuest();

        $this->get(route('properties.index'))->assertRedirect(route('login'));
        $this->get(route('properties.my-listings'))->assertRedirect(route('login'));
    }

    public function test_guest_cannot_access_protected_pages(): void
    {
        $this->get(route('properties.index'))->assertRedirect(route('login'));
        $this->get(route('properties.my-listings'))->assertRedirect(route('login'));
        $this->get(route('properties.create'))->assertRedirect(route('login'));
    }
}
