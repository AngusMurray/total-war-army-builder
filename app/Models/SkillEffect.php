<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SkillEffect extends Model
{
    /** @use HasFactory<\Database\Factories\SkillEffectFactory> */
    use HasFactory;
    use SoftDeletes;

    public function skillNode() 
    { 
        return $this->belongsTo(SkillNode::class); 
    }

}
