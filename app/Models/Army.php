<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Army extends Model
{
    /** @use HasFactory<\Database\Factories\ArmyFactory> */
    use HasFactory;
    use SoftDeletes;

    public function faction() 
    { 
        return $this->belongsTo(Faction::class); 
    }
    
    public function user() 
    { 
        return $this->belongsTo(User::class); 
    }

    public function units()
    {
        return $this->belongsToMany(Unit::class, 'army_units')
            ->using(ArmyUnit::class)
            ->withPivot(['quantity', 'sort_order', 'is_general'])
            ->withTimestamps();
    }
}
