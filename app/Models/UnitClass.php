<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UnitClass extends Model
{
    /** @use HasFactory<\Database\Factories\UnitClassFactory> */
    use HasFactory;
    use SoftDeletes;
}
