<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class ArmyUnit extends Pivot
{
    protected $table = 'army_units';
    public $incrementing = true; 

    public function army()
    { 
        return $this->belongsTo(Army::class); 
    }
    
    public function unit() 
    { 
        return $this->belongsTo(Unit::class); 
    }

    public function skillNodes()
    {
        return $this->belongsToMany(SkillNode::class, 'army_unit_skills')
            ->withPivot('level')
            ->withTimestamps();
    }
}
