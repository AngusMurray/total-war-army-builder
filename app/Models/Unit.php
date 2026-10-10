<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Unit extends Model
{
    /** @use HasFactory<\Database\Factories\UnitFactory> */
    use HasFactory;
    use SoftDeletes;

    public function unitClass() 
    {
         return $this->belongsTo(UnitClass::class); 
    }

    public function unitCategory() 
    { 
        return $this->belongsTo(UnitCategory::class); 
    }
    
    public function races() 
    {
        return $this->belongsToMany(Race::class, 'race_unit'); 
    }

    public function skillTree() 
    { 
        return $this->hasOne(SkillTree::class); 
    }

    public function exclusiveFactions()
    {
        return $this->belongsToMany(Faction::class, 'faction_unit')
            ->wherePivot('permission', 'include');
    }
}
