<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'full_name',
        'contact_number',
        'room_id',
        'stay_start',
        'stay_end',
        'status',
    ];

    protected $casts = [
        'stay_start' => 'date',
        'stay_end' => 'date',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    // Helper methods
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function getDaysRemainingAttribute(): ?int
    {
        if (!$this->stay_end) return null;
        
        $now = now();
        $endDate = $this->stay_end;
        
        if ($endDate < $now) return 0;
        
        return $now->diffInDays($endDate);
    }

    // Boot method to update room occupancy
    protected static function boot()
    {
        parent::boot();

        static::created(function ($student) {
            if ($student->room_id && $student->status === 'active') {
                $student->room->updateOccupancy();
            }
        });

        static::updated(function ($student) {
            if ($student->room_id) {
                $student->room->updateOccupancy();
            }
            
            // If room changed, update both old and new rooms
            if ($student->isDirty('room_id')) {
                $oldRoomId = $student->getOriginal('room_id');
                if ($oldRoomId) {
                    Room::find($oldRoomId)->updateOccupancy();
                }
            }
        });

        static::deleted(function ($student) {
            if ($student->room_id) {
                $student->room->updateOccupancy();
            }
        });
    }
}