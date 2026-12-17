<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Booking extends Model
{
    protected $fillable = [
        'user_id',
        'room_id',
        'title',
        'organization',
        'activity_type',
        'participant_count',
        'description',
        'contact_name',
        'contact_phone',
        'academic_year',
        'semester',
        'booking_date',
        'start_time',
        'end_time',
        'status',
        'reviewed_by',
        'reviewed_at',
        'rejection_reason',
    ];

    protected function casts(): array
    {
        return [
            'booking_date' => 'date',
            'reviewed_at' => 'datetime',
            'participant_count' => 'integer',
        ];
    }

    protected $casts = [
    'booking_date' => 'date',
    ];

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function documents(): HasMany
    {
        return $this->hasMany(BookingDocument::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function bookingReturn(): HasOne
    {
        return $this->hasOne(BookingReturn::class);
    }

    public function returnRecord()
    {
        return $this->hasOne(
            \App\Models\BookingReturn::class,
            'booking_id'
        );
    }
}
