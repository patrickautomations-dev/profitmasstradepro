<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SignInTest extends TestCase
{
    use RefreshDatabase;

    public function test_registered_user_signs_in_without_onboarding(): void
    {
        $user = User::create([
            'name' => 'Existing User',
            'email' => 'existing@example.com',
            'phone' => '+1 5550000000',
            'country' => 'United States',
            'password' => 'secret123',
        ]);

        $response = $this->post('/sign-in', [
            'email' => 'EXISTING@EXAMPLE.COM',
            'password' => 'secret123',
        ]);

        $response->assertRedirect('/dashboard');
        $response->assertSessionHas('onboarding.completed', true);
        $response->assertSessionHas('profitmasstradepro_kyc.status', 'not_submitted');
        $response->assertSessionHas('profitmasstradepro_user', [
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'country' => $user->country,
        ]);
    }

    public function test_invalid_credentials_are_rejected(): void
    {
        User::create([
            'name' => 'Existing User',
            'email' => 'existing@example.com',
            'phone' => '+1 5550000000',
            'country' => 'United States',
            'password' => 'secret123',
        ]);

        $response = $this->post('/sign-in', [
            'email' => 'existing@example.com',
            'password' => 'wrong-password',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }
}
