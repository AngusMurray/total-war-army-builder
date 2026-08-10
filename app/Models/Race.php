<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Race extends Model
{
    /** @use HasFactory<\Database\Factories\RaceFactory> */
    use HasFactory;
    use SoftDeletes;
    

    public function factions()
    { 
        return $this->hasMany(Faction::class); 
    }

    public function units() 
    { 
        return $this->belongsToMany(Unit::class, 'race_unit'); 
    }
}
