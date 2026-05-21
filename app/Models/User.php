<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Collection;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    public const TYPES = [
        'super_admin',
        'admin',
        'manager',
        'cashier',
        'stock',
        'accountant',
        'goldsmith',
        'auditor',
    ];

    protected $fillable = [
        'company_id',
        'branch_id',
        'name',
        'email',
        'phone',
        'password',
        'avatar',
        'user_type',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    // ---------------- relations ---------------------------------------------

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'role_user')->withTimestamps();
    }

    // ---------------- helpers -----------------------------------------------

    public function isSuperAdmin(): bool
    {
        return $this->user_type === 'super_admin';
    }

    /** @var Collection<int,string>|null */
    protected ?Collection $cachedPermissions = null;

    public function permissionSlugs(): Collection
    {
        if ($this->cachedPermissions !== null) {
            return $this->cachedPermissions;
        }

        $slugs = $this->roles()
            ->with('permissions:id,slug')
            ->get()
            ->flatMap(fn (Role $r) => $r->permissions->pluck('slug'))
            ->unique()
            ->values();

        return $this->cachedPermissions = $slugs;
    }

    public function hasPermission(string $slug): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }
        return $this->permissionSlugs()->contains($slug);
    }

    public function hasAnyPermission(array $slugs): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }
        $perms = $this->permissionSlugs();
        foreach ($slugs as $s) {
            if ($perms->contains($s)) {
                return true;
            }
        }
        return false;
    }

    public function hasRole(string|array $names): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }
        $names = (array) $names;
        return $this->roles()->whereIn('name', $names)->exists();
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('status', 'active');
    }
}
