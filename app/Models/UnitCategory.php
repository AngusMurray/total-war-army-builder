<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UnitCategory extends Model
{
    /** @use HasFactory<\Database\Factories\UnitCategoryFactory> */
    use HasFactory;
    use SoftDeletes;

    protected $fillable = ['key', 'name'];

    public function units() 
    { 
        return $this->hasMany(Unit::class); 
    }
}
