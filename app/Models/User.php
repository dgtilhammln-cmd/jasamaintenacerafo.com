<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'permissions',
        'is_active',
        'mcp_token_hash',
        'mcp_token_created_at',
        'mcp_token_last_used_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'mcp_token_hash',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at'      => 'datetime',
            'password'               => 'hashed',
            'permissions'            => 'array',
            'is_active'              => 'boolean',
            'mcp_token_created_at'   => 'datetime',
            'mcp_token_last_used_at' => 'datetime',
        ];
    }

    /**
     * Check if user is an active Super Admin.
     */
    public function isSuperAdmin(): bool
    {
        return (bool) $this->is_active && strtolower((string) $this->role) === 'superadmin';
    }

    /**
     * Check if user is allowed to use MCP (/mcp & /admin/mcp):
     * - Active Super Admin always has access.
     * - Active Admin custom role has access only when 'mcp' permission is checked in Role Access.
     */
    public function canAccessMcp(): bool
    {
        if (!$this->is_active) {
            return false;
        }

        if ($this->isSuperAdmin()) {
            return true;
        }

        return is_array($this->permissions) && in_array('mcp', $this->permissions, true);
    }

    /**
     * Check if user has permission to access a specific module
     */
    public function hasPermission(string $module): bool
    {
        if (!$this->is_active) {
            return false;
        }

        if ($module === 'mcp') {
            return $this->canAccessMcp();
        }

        // Superadmin or null permissions array = full access to everything
        if ($this->role === 'superadmin' || is_null($this->permissions)) {
            return true;
        }

        return in_array($module, $this->permissions ?? []);
    }
}
