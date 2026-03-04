<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Announcement extends Model
{
    /**
     * @var array<string>
     */
    protected $fillable = [
        'title',
        'body',
        'created_by',
        'published_at',
    ];

    /**
     * @var array<string>
     */
    protected $casts = [
        'published_at' => 'datetime',
    ];

    /**
     * Get the user who created this announcement.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
