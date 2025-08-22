<?php

namespace App\Models;

use App\Models\Traits\BelongsToOrganization;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Contact extends Model
{
    use BelongsToOrganization;

    /**
     * Pagination and limits
     */
    public const PAGINATION_PER_PAGE = 15;

    public const MAX_META_FIELDS = 5;

    /**
     * Field length constraints
     */
    public const MAX_FIRST_NAME_LENGTH = 255;

    public const MAX_LAST_NAME_LENGTH = 255;

    public const MAX_EMAIL_LENGTH = 255;

    public const MAX_PHONE_LENGTH = 255;

    /**
     * Avatar constraints
     */
    public const AVATAR_MAX_SIZE_KB = 2048;

    public const AVATAR_ALLOWED_MIMES = ['jpeg', 'png', 'jpg', 'gif'];

    protected $fillable = [
        'organization_id',
        'first_name',
        'last_name',
        'email',
        'phone',
        'avatar_path',
        'created_by',
        'updated_by',
    ];

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function notes(): HasMany
    {
        return $this->hasMany(ContactNote::class);
    }

    public function meta(): HasMany
    {
        return $this->hasMany(ContactMeta::class);
    }

    public function getFullNameAttribute(): string
    {
        return trim($this->first_name.' '.$this->last_name);
    }
}
