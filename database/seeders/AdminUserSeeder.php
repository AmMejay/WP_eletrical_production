<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = config('admin.email');
        $password = config('admin.password');

        if (! $email || ! $password) {
            $this->command?->warn('ADMIN_EMAIL/ADMIN_PASSWORD não definidos no .env; admin não criado.');

            return;
        }

        // is_admin não é mass-assignable no model; desprotege só aqui.
        Model::unguarded(fn () => User::updateOrCreate(
            ['email' => $email],
            [
                'name' => config('admin.name'),
                'password' => Hash::make($password),
                'phone' => config('admin.phone'),
                'role' => 'user',
                'is_admin' => true,
                'email_verified_at' => now(),
            ],
        ));
    }
}
