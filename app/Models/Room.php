<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'max_capacity',
        'current_occupancy',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Relationships
    public function students()
    {
        return $this->hasMany(Student::class);
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    public function hasAvailableSpace(): bool
    {
        return $this->current_occupancy < $this->max_capacity;
    }

    public function getAvailableSpaceAttribute(): int
    {
        return $this->max_capacity - $this->current_occupancy;
    }

   
    // Update occupancy when students are added/removed
    public function updateOccupancy(): void
    {
        $this->current_occupancy = $this->students()->where('status', 'active')->count();
        $this->save();
    }
}