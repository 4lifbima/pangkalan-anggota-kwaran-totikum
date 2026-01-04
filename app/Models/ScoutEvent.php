<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ScoutEvent extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'location',
        'start_datetime',
        'end_datetime',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'start_datetime' => 'datetime',
            'end_datetime' => 'datetime',
        ];
    }

    /**
     * Get the user who created this event
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get attendance records for this event
     */
    public function attendances(): HasMany
    {
        return $this->hasMany(EventAttendance::class, 'event_id');
    }

    /**
     * Get members attending this event
     */
    public function members(): BelongsToMany
    {
        return $this->belongsToMany(Member::class, 'event_attendance', 'event_id', 'member_id')
            ->withPivot(['status', 'remarks'])
            ->withTimestamps();
    }

    /**
     * Get present members count
     */
    public function getPresentCountAttribute(): int
    {
        return $this->attendances()->where('status', 'present')->count();
    }
}
