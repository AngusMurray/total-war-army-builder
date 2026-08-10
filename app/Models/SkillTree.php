<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SkillTree extends Model
{
    /** @use HasFactory<\Database\Factories\SkillTreeFactory> */
    use HasFactory;
    use SoftDeletes;
        
    public function unit() 
    { 
        return $this->belongsTo(Unit::class); 
    }
    public function nodes() 
    { 
        return $this->hasMany(SkillNode::class);
    }
}
