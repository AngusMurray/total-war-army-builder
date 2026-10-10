<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SkillTree extends Model
{
    /** @use HasFactory<\Database\Factories\SkillTreeFactory> */
    use HasFactory;
        
    public function unit() 
    { 
        return $this->belongsTo(Unit::class); 
    }
    public function nodes() 
    { 
        return $this->hasMany(SkillNode::class);
    }
}
