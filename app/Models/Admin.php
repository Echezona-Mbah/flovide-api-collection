<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'role',
        'skills',
        'experience',
        'profile_picture', 
        'portfolio_links',
        'social_media_accounts',
        'languages_spoken', 
        'emergency_contact',
        'linkedin_profile',
        'failed_attempts',
        'locked_until',
    ];

    protected $hidden = [
        'password'
    ];
    protected $casts = [
        'locked_until' => 'datetime',
        'permissions' => 'array',
    ];

    // Admins can create many blog posts
    public function blogPosts()
    {
        return $this->hasMany(BlogPost::class, 'author_id');
    }

    // Role helpers
    public function isSuperAdmin(): bool
    {
        return $this->role === 'Super Admin';
    }

    public function isEditor(): bool
    {
        return $this->role === 'Editor';
    }

    public function isContentManager(): bool
    {
        return $this->role === 'Content Manager';
    }

    // Permissions
    public function hasPermission(string $permission): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        if ($this->permissions !== null) {
            return in_array($permission, $this->permissions, true);
        }

        $rolePermissions = config('admin_permissions', []);
        $permissions = $rolePermissions[$this->permissionRoleName()] ?? [];

        return in_array('*', $permissions, true) || in_array($permission, $permissions, true);
    }

    public function permissionRoleName(): string
    {
        $role = (string) $this->role;
        $rolePermissions = config('admin_permissions', []);

        if (array_key_exists($role, $rolePermissions) || $role === '') {
            return $role;
        }

        if (ctype_digit($role)) {
            return AdminRole::query()->whereKey($role)->value('name') ?? $role;
        }

        return $role;
    }

}
