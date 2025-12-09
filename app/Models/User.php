<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
  public function student()
    {
        return $this->hasOne(Student::class);
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    // Helper methods
    public function isManager(): bool
    {
        return $this->role === 'manager';
    }

    public function isStudent(): bool
    {
        return $this->role === 'student';
    }
}