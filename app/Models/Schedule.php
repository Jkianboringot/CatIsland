<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    
    public function user(){
        return $this->hasMany(User::class);
    }

    public function bus(){
        return $this->hasMany(Bus::class);
    }
}
