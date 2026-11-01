<?php

namespace App\Models;

use App\Enums\UnitCaste;
use App\Enums\UnitCategory;
use App\Enums\UnitClass;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    /** @use HasFactory<\Database\Factories\UnitFactory> */
    use HasFactory;
    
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
                'unit_class' => UnitClass::class,
                'unit_category' => UnitCategory::class,
            ];
        }
}
