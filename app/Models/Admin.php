<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class Admin extends Authenticatable
{
    use HasRoles, Notifiable, SoftDeletes;

    protected $table = 'admins';

    protected string $guard_name = 'admin';

    /**
     * Strictly allow only safe profile fields for mass assignment.
     * Security fields (role, status, failed_attempts, locked_until, totp_secret)
     * must always be assigned explicitly in trusted controller/service logic.
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'avatar',
        'phone',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'totp_secret',
        'two_factor_recovery_codes',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'two_factor_enabled' => 'boolean',
            'two_factor_confirmed_at' => 'datetime',
            'locked_until' => 'datetime',
            'last_login_at' => 'datetime',
            'password_changed_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(AdminAuditLog::class, 'admin_id');
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function isLocked(): bool
    {
        return $this->locked_until !== null && $this->locked_until->isFuture();
    }

    public function lockoutMinutesRemaining(): int
    {
        if (! $this->isLocked()) {
            return 0;
        }

        return max(1, (int) now()->diffInMinutes($this->locked_until, false) + 1);
    }

    public function recordFailedLogin(): void
    {
        $maxAttempts = (int) config('cms.security.max_login_attempts', 5);
        $lockMinutes = (int) config('cms.security.lockout_minutes', 15);

        $this->failed_attempts = (int) $this->failed_attempts + 1;

        if ($this->failed_attempts >= $maxAttempts) {
            $this->locked_until = now()->addMinutes($lockMinutes);
        }

        $this->save();
    }

    public function recordSuccessfulLogin(string $ipAddress): void
    {
        $this->failed_attempts = 0;
        $this->locked_until = null;
        $this->last_login_at = now();
        $this->last_login_ip = $ipAddress;
        $this->save();
    }

    public function canModule(string $permission): bool
    {
        if ($this->role === 'super_admin' || $this->hasRole('super_admin', 'admin')) {
            return true;
        }

        return $this->hasPermissionTo($permission, 'admin');
    }

    public function getInitialsAttribute(): string
    {
        $parts = preg_split('/\s+/', trim($this->name ?: 'Admin'));
        $initials = '';
        foreach (array_slice($parts, 0, 2) as $part) {
            $initials .= strtoupper(substr($part, 0, 1));
        }

        return $initials ?: 'AD';
    }

    public function getAvatarUrlAttribute(): ?string
    {
        if (! $this->avatar) {
            return null;
        }

        return asset('storage/' . ltrim($this->avatar, '/'));
    }
}
