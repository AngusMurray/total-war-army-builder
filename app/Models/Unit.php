<?php

namespace App\Models;

use App\Enums\UnitCaste;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    /** @use HasFactory<\Database\Factories\UnitFactory> */
    use HasFactory;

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

    protected function casts(): array
        {
            return [
                'caste' => UnitCaste::class,
            ];
        }
}
