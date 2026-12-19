<?php

namespace App\Support\GameData\Importers;

use App\Enums\UnitCaste;
use App\Models\Faction;
use App\Models\Unit;
use App\Support\GameData\TableImporter;

/**
 * Campaign-style lords: a faction's legendary lord is only available to that
 * faction, not to the other factions of its race.
 *
 * The custom battle roster gives every Empire faction every Empire lord, so
 * this adds faction_unit "denied" rows (allowed = false) for the other factions
 * of the same race. It only inserts missing rows, so anything the game's own
 * exclusive-permissions table said (FactionUnitImporter) is never overridden.
 *
 * A lord unit belongs to a faction when the unit's name starts with the
 * faction's legendary_lord_name ("Boris Todbringer" also covers
 * "Boris Todbringer (Custom VO)" and every mount variant). If several factions
 * match, the longest lord name wins. Must run after FactionUnitImporter.
 */
class LegendaryLordImporter extends TableImporter
{
    protected bool $timestamps = false;
    protected bool $insertOnly = true;

    /**
     * Factions whose "legendary lord" is really a generic lord type that every
     * faction of the race can recruit, so it must not be hidden from them.
     */
    private const GENERIC_LEADERS = [
        'Daemon Prince',
        'Fay Enchantress',
        'Sisters of Twilight',
    ];

    protected function table(): string   { return 'faction_unit'; }
    protected function uniqueBy(): array { return ['faction_id', 'unit_id']; }

    protected function rows(): \Generator
    {
        $factions = Faction::all(['id', 'race_id', 'legendary_lord_name'])
            ->reject(fn (Faction $f) => in_array($f->legendary_lord_name, self::GENERIC_LEADERS, true));

        $lords = Unit::query()->where('caste', UnitCaste::Lord->value)->get(['id', 'name']);

        foreach ($lords as $unit) {
            $owner = $factions
                ->filter(fn (Faction $f) => str_starts_with($unit->name, $f->legendary_lord_name))
                ->sortByDesc(fn (Faction $f) => strlen($f->legendary_lord_name))
                ->first();

            if (!$owner) {
                continue; // generic lord: everyone in the race keeps it
            }

            foreach ($factions->where('race_id', $owner->race_id) as $other) {
                if ($other->id === $owner->id) {
                    continue;
                }

                yield ['faction_id' => $other->id, 'unit_id' => $unit->id, 'allowed' => false];
            }
        }
    }
}