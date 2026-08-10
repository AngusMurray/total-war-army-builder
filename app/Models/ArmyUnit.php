<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class ArmyUnit extends Pivot
{
    public function skillNodes()
    {
        return $this->belongsToMany(SkillNode::class, 'army_unit_skills')
            ->withPivot('level')
            ->withTimestamps();
    }
}
