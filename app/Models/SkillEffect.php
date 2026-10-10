<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SkillEffect extends Model
{
    /** @use HasFactory<\Database\Factories\SkillEffectFactory> */
    use HasFactory;

    public function skillNode() 
    { 
        return $this->belongsTo(SkillNode::class); 
    }

}
