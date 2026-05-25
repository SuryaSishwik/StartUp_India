<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory;
    use Notifiable;

    public const ROLE_ADMIN = 'admin';
    public const ROLE_FOUNDER = 'founder';
    public const ROLE_INVESTOR = 'investor';

    public const ROLES = [
        self::ROLE_ADMIN => 'Admin',
        self::ROLE_FOUNDER => 'Startup Founder',
        self::ROLE_INVESTOR => 'Investor',
    ];

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_admin',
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
        ];
    }

    public function startups()
    {
        return $this->hasMany(Startup::class, 'founder_user_id');
    }

    public function portalNotifications()
    {
        return $this->hasMany(PortalNotification::class);
    }

    public function investorInterests()
    {
        return $this->hasMany(InvestorInterest::class);
    }

    public function hasRole(string ...$roles): bool
    {
        if ($this->is_admin && in_array(self::ROLE_ADMIN, $roles, true)) {
            return true;
        }

        return in_array($this->role, $roles, true);
    }

    public function isAdmin(): bool
    {
        return $this->hasRole(self::ROLE_ADMIN);
    }

    public function roleLabel(): string
    {
        if ($this->is_admin) {
            return self::ROLES[self::ROLE_ADMIN];
        }

        return self::ROLES[$this->role] ?? 'Team Member';
    }

    public function portalRoute(): string
    {
        if ($this->isAdmin()) {
            return 'dashboard';
        }

        return match ($this->role) {
            self::ROLE_INVESTOR => 'investor.dashboard',
            default => 'founder.dashboard',
        };
    }
}
