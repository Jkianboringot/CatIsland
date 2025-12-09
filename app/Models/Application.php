<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'room_id',
        'reason',
        'preferred_start_date',
        'preferred_end_date',
        'status',
        'manager_notes',
    ];

    protected $casts = [
        'preferred_start_date' => 'date',
        'preferred_end_date' => 'date',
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
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    public function approve(int $roomId, string $notes = null): void
    {
        $this->update([
            'status' => 'approved',
            'room_id' => $roomId,
            'manager_notes' => $notes,
        ]);

        // Create student record
        Student::create([
            'user_id' => $this->user_id,
            'full_name' => $this->user->name,
            'contact_number' => $this->user->student->contact_number ?? 'N/A',
            'room_id' => $roomId,
            'stay_start' => $this->preferred_start_date,
            'stay_end' => $this->preferred_end_date,
            'status' => 'active',
        ]);
    }

    public function reject(string $notes = null): void
    {
        $this->update([
            'status' => 'rejected',
            'manager_notes' => $notes,
        ]);
    }
}