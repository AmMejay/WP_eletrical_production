<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class TwoFactorGateTest extends TestCase
{
    use RefreshDatabase;

    public function test_unverified_user_is_sent_back_to_code_page(): void
    {
        $user = User::factory()->create(['role' => 'user', 'phone' => '11999999999']);

        foreach (['/', '/dashboard', '/profile'] as $url) {
            $this->actingAs($user)->get($url)->assertRedirect(route('verification.notice'));
        }

        $this->actingAs($user)->get(route('verification.notice'))->assertOk();
    }

    public function test_login_skips_2fa_when_disabled(): void
    {
        config(['auth.two_factor_enabled' => false]);
        $user = User::factory()->create(['role' => 'user', 'phone' => '11999999999', 'password' => 'secret-pass-123']);

        $this->post('/login', ['email' => $user->email, 'password' => 'secret-pass-123'])
            ->assertRedirect(route('dashboard', absolute: false));

        $this->get('/profile')->assertOk();
    }

    public function test_login_requires_code_when_enabled(): void
    {
        Notification::fake();
        $user = User::factory()->create(['role' => 'user', 'phone' => '11999999999', 'password' => 'secret-pass-123']);

        $this->post('/login', ['email' => $user->email, 'password' => 'secret-pass-123'])
            ->assertRedirect(route('verification.notice'));

        $this->get('/profile')->assertRedirect(route('verification.notice'));
    }

    public function test_verified_user_passes(): void
    {
        $user = User::factory()->create(['role' => 'user', 'phone' => '11999999999']);

        $this->actingAs($user)->withSession(['two_factor_passed' => true])
            ->get('/profile')->assertOk();
    }
}
