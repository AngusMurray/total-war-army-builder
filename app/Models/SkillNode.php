<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SkillNode extends Model
{
    /** @use HasFactory<\Database\Factories\SkillNodeFactory> */
    use HasFactory;
    use SoftDeletes;


    public function skillTree() 
    { 
        return $this->belongsTo(SkillTree::class); 
    }

    public function category() 
    { 
        return $this->belongsTo(SkillCategory::class, 'skill_category_id'); 
    }

    public function effects() 
    { 
        return $this->hasMany(SkillEffect::class); 
    }

    public function parents()
    {
        return $this->belongsToMany(SkillNode::class, 'skill_node_links', 'child_id', 'parent_id')
            ->withPivot('requirement_type');
    }


    public function children()
    {
        return $this->belongsToMany(SkillNode::class, 'skill_node_links', 'parent_id', 'child_id')
            ->withPivot('requirement_type');
    }

    /**
     * Can this node be taken given the set of already-taken node IDs?
     */
    public function isUnlockedBy(\Illuminate\Support\Collection $takenNodeIds): bool
    {
        $parents = $this->parents;

        if ($parents->isEmpty()) {
            return true;
        }

        return $parents->groupBy('pivot.requirement_type')->every(function ($group, $type) use ($takenNodeIds) {
            return $type === 'any'
                ? $group->pluck('id')->intersect($takenNodeIds)->isNotEmpty()
                : $group->pluck('id')->diff($takenNodeIds)->isEmpty();
        });
    }
}
