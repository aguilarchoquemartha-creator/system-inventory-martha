<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\Auditable;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes, Auditable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'email_verified_at',
        'last_login_at',
        'last_login_ip',
        'login_attempts',
        'locked_until',
        'force_password_change',
        'permissions',
        'two_factor_enabled',
        'two_factor_secret',
        'recovery_tokens',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
        'recovery_tokens',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login_at' => 'datetime',
        'locked_until' => 'datetime',
        'password' => 'hashed',
        'force_password_change' => 'boolean',
        'two_factor_enabled' => 'boolean',
        'permissions' => 'array',
    ];

    /**
     * Check if user is admin
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user is locked
     */
    public function isLocked(): bool
    {
        return $this->locked_until && $this->locked_until->isFuture();
    }

    /**
     * Check if user needs password change
     */
    public function needsPasswordChange(): bool
    {
        return $this->force_password_change;
    }

    /**
     * Check if user has two factor enabled
     */
    public function hasTwoFactorEnabled(): bool
    {
        return $this->two_factor_enabled && !empty($this->two_factor_secret);
    }

    /**
     * Get user permissions
     */
    public function getPermissionsAttribute($value)
    {
        return $value ? json_decode($value, true) : [];
    }

    /**
     * Set user permissions
     */
    public function setPermissionsAttribute($value)
    {
        $this->attributes['permissions'] = $value ? json_encode($value) : null;
    }

    /**
     * Check if user has specific permission
     */
    public function hasPermission(string $permission): bool
    {
        // Admin has all permissions
        if ($this->isAdmin()) {
            return true;
        }

        // Check specific user permissions
        $userPermissions = $this->permissions ?? [];
        if (in_array($permission, $userPermissions)) {
            return true;
        }

        // Check role permissions
        $rolePermissions = $this->rolePermissions()
                              ->where('allowed', true)
                              ->pluck('permission.name')
                              ->toArray();

        return in_array($permission, $rolePermissions);
    }

    /**
     * Check if user has any of the given permissions
     */
    public function hasAnyPermission(array $permissions): bool
    {
        foreach ($permissions as $permission) {
            if ($this->hasPermission($permission)) {
                return true;
            }
        }
        return false;
    }

    /**
     * Check if user has all of the given permissions
     */
    public function hasAllPermissions(array $permissions): bool
    {
        foreach ($permissions as $permission) {
            if (!$this->hasPermission($permission)) {
                return false;
            }
        }
        return true;
    }

    /**
     * Get role permissions relationship
     */
    public function rolePermissions()
    {
        return $this->hasMany(RolePermission::class, 'role_id');
    }

    /**
     * Get permissions relationship
     */
    public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'role_permissions', 'role_id', 'permission_id')
                    ->withPivot('allowed')
                    ->wherePivot('allowed', true);
    }

    /**
     * Get password reset tokens
     */
    public function passwordResets()
    {
        return $this->hasMany(PasswordReset::class, 'email', 'email');
    }

    /**
     * Record login attempt
     */
    public function recordLoginAttempt(string $ip = null): void
    {
        $this->increment('login_attempts');
        $this->last_login_ip = $ip;
        $this->save();

        // Lock account after 5 failed attempts for 15 minutes
        if ($this->login_attempts >= 5) {
            $this->locked_until = now()->addMinutes(15);
            $this->save();
        }
    }

    /**
     * Record successful login
     */
    public function recordSuccessfulLogin(string $ip = null): void
    {
        $this->login_attempts = 0;
        $this->last_login_at = now();
        $this->last_login_ip = $ip;
        $this->locked_until = null;
        $this->save();
    }

    /**
     * Check if password needs rehash
     */
    public function passwordNeedsRehash(): bool
    {
        return !password_get_info($this->password)['algo'];
    }
}
