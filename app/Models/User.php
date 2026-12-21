<?php
// GasPrint | Bagian Raisya


namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    /** Daftar role yang dipakai di seluruh aplikasi. */
    public const ROLES = [
        'customer' => 'Customer',
        'kasir' => 'Kasir',
        'percetakan' => 'Percetakan',
        'admin' => 'Admin',
    ];

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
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
        ];
    }

    public function labelRole(): string
    {
        return self::ROLES[$this->role] ?? ucfirst((string) $this->role);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isCustomer(): bool
    {
        return $this->role === 'customer';
    }

    /** Nama layout yang dipakai user ini (dipakai halaman profil). */
    public function layout(): string
    {
        return match ($this->role) {
            'admin' => 'layouts.admin',
            'customer' => 'layouts.customer',
            'kasir' => 'layouts.kasir',
            'percetakan' => 'layouts.percetakan',
            default => 'layouts.staf',
        };
    }
}
