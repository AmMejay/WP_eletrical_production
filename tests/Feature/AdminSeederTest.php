<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_creates_and_updates_admin(): void
    {
        config(['admin.email' => 'admin@example.test', 'admin.password' => 'secret-pass-123']);

        $this->seed(AdminUserSeeder::class);
        $this->seed(AdminUserSeeder::class);

        $admin = User::where('email', 'admin@example.test')->sole();
        $this->assertTrue($admin->isAdmin());
        $this->assertNotNull($admin->email_verified_at);
        $this->assertTrue(Hash::check('secret-pass-123', $admin->password));
    }

    public function test_regular_user_is_not_admin(): void
    {
        $this->assertFalse(User::factory()->make()->isAdmin());
    }
}
