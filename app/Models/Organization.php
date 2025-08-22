<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Organization extends Model
{
    /**
     * User role constants
     */
    public const ROLE_ADMIN = 'Admin';

    public const ROLE_MEMBER = 'Member';

    /**
     * Get all available user roles
     */
    public static function getRoles(): array
    {
        return [
            self::ROLE_ADMIN,
            self::ROLE_MEMBER,
        ];
    }

    /**
     * Check if a role is valid
     */
    public static function isValidRole(string $role): bool
    {
        return in_array($role, self::getRoles());
    }

    protected $fillable = [
        'name',
        'slug',
        'owner_user_id',
    ];

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_user_id');
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class)
            ->withPivot('role')
            ->withTimestamps();
    }

    public function contacts(): HasMany
    {
        return $this->hasMany(Contact::class);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($organization) {
            if (empty($organization->slug)) {
                $organization->slug = \Str::slug($organization->name);
            }
        });
    }
}
