<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Faction extends Model
{
    /** @use HasFactory<\Database\Factories\FactionFactory> */
    use HasFactory;
    use SoftDeletes;

    public function race() 
    { 
        return $this->belongsTo(Race::class); 
    }

    public function armies()
    { 
        return $this->hasMany(Army::class); 
    }

    public function exclusiveUnits()
    {
        return $this->belongsToMany(Unit::class, 'faction_unit')
            ->wherePivot('permission', 'include');
    }

    public function excludedUnits()
    {
        return $this->belongsToMany(Unit::class, 'faction_unit')
            ->wherePivot('permission', 'exclude');
    }

        /**
     * The units this faction can actually recruit:
     * race roster + faction-exclusive, minus faction-excluded.
     */
    public function availableUnits()
    {
        $excludedIds = $this->excludedUnits()->pluck('units.id');

        return Unit::query()
            ->where(function ($q) {
                $q->whereHas('races', fn ($q) => $q->where('races.id', $this->race_id))
                  ->orWhereHas('exclusiveFactions', fn ($q) => $q->where('factions.id', $this->id));
            })
            ->whereNotIn('id', $excludedIds)
            ->get();
    }
}
