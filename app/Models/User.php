<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'phone', 'password', 'role_id', 'is_active'];

    protected $hidden = ['password', 'remember_token'];

    protected ?array $permissionCache = null;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'is_active' => 'boolean',
            'password' => 'hashed',
        ];
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function isSuperAdmin(): bool
    {
        return $this->role?->slug === Role::SUPER_ADMIN;
    }

    /** Whether this user may enter the /admin area at all. */
    public function canAccessAdmin(): bool
    {
        return $this->is_active && $this->role_id !== null;
    }

    /** Super admins pass every check; other roles need the permission slug assigned to their role. */
    public function hasPermission(string $slug): bool
    {
        if (! $this->canAccessAdmin()) {
            return false;
        }
        if ($this->isSuperAdmin()) {
            return true;
        }
        $this->permissionCache ??= $this->role->permissions()->pluck('slug')->all();

        return in_array($slug, $this->permissionCache, true);
    }
}
