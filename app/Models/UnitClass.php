<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UnitClass extends Model
{
    /** @use HasFactory<\Database\Factories\UnitClassFactory> */
    use HasFactory;

    protected $fillable = ['key', 'name'];

    public function units() 
    { 
        return $this->hasMany(Unit::class); 
    }
}
