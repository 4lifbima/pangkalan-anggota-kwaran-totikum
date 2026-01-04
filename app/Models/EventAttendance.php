<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventAttendance extends Model
{
    use HasFactory;

    protected $table = 'event_attendance';

    protected $fillable = [
        'event_id',
        'member_id',
        'status',
        'remarks',
    ];

    /**
     * Get the event this attendance belongs to
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(ScoutEvent::class, 'event_id');
    }

    /**
     * Get the member this attendance belongs to
     */
    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    /**
     * Get status badge color
     */
    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'present' => 'green',
            'absent' => 'red',
            'excused' => 'yellow',
            'late' => 'orange',
            default => 'slate',
        };
    }
}
