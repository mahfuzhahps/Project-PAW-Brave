<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'category_id', 'faculty_id', 'title', 'organizer', 'description',
    'poster_path', 'start_at', 'end_at', 'date_label', 'sessions',
    'schedule_note', 'format', 'location', 'platform', 'meeting_url',
    'fee_type', 'price_amount', 'audience', 'requires_registration',
    'registration_deadline', 'registration_url',
])]
#[Hidden(['demo_key', 'inspectionNote', 'inspection_note'])]
class Event extends Model
{
    use HasFactory;

    public const STATUSES = ['pending', 'approved', 'rejected'];

    public const FORMATS = ['luring', 'daring', 'hybrid'];

    protected function casts(): array
    {
        return [
            'start_at' => 'datetime',
            'end_at' => 'datetime',
            'sessions' => 'array',
            'price_amount' => 'integer',
            'requires_registration' => 'boolean',
            'registration_deadline' => 'date',
            'reviewed_at' => 'datetime',
        ];
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function faculty(): BelongsTo
    {
        return $this->belongsTo(Faculty::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function inspectionNote(): HasOne
    {
        return $this->hasOne(InspectionNote::class);
    }

    public function bookmarks(): HasMany
    {
        return $this->hasMany(Bookmark::class);
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('status', 'approved');
    }
}
