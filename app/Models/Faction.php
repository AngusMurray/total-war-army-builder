<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Faction extends Model
{
    /** @use HasFactory<\Database\Factories\FactionFactory> */
    use HasFactory;

    public function race() 
    { 
        return $this->belongsTo(Race::class); 
    }

    public function units()
    {
        return $this->belongsToMany(Unit::class, 'faction_unit')
            ->withPivot('allowed');
    }

    public function armies()
    { 
        return $this->hasMany(Army::class); 
    }

    public function availableUnits(): Builder
    {
        return Unit::query()
            ->where(fn ($q) => $q
                ->whereHas('races', fn ($r) => $r->whereKey($this->race_id))
                ->orWhereHas('factions', fn ($f) => $f
                    ->where('factions.id', $this->id)
                    ->where('faction_unit.allowed', true)))
            ->whereDoesntHave('factions', fn ($f) => $f
                ->where('factions.id', $this->id)
                ->where('faction_unit.allowed', false));
    }
}
