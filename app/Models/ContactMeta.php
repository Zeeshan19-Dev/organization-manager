<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContactMeta extends Model
{
    protected $table = 'contact_meta';

    /**
     * Field length constraints
     */
    public const MAX_KEY_LENGTH = 255;

    public const MAX_VALUE_LENGTH = 1000;

    protected $fillable = [
        'contact_id',
        'key',
        'value',
    ];

    public function contact(): BelongsTo
    {
        return $this->belongsTo(Contact::class);
    }
}
