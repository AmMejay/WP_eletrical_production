<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Notifications\SendVerificationCode;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\HasApiTokens;

// diz que a coluna telefone pode ser salva no banco
class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'role',
        'verification_code',
        'verification_code_expires_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'verification_code_expires_at' => 'datetime',
        ];
    }

    public function homeUrl(): string
    {
        return route($this->role === 'electrician' ? 'dashboard.eletricista' : 'dashboard', absolute: false);
    }

    public function isAdmin(): bool
    {
        return (bool) $this->is_admin;
    }

    /** Gera, armazena (hash) e envia por e-mail um código 2FA de 6 dígitos. */
    public function sendTwoFactorCode(): void
    {
        $code = (string) random_int(100000, 999999);

        $this->forceFill([
            'verification_code' => Hash::make($code),
            'verification_code_expires_at' => now()->addMinutes(10),
        ])->save();

        $this->notify(new SendVerificationCode($code));
    }
}
