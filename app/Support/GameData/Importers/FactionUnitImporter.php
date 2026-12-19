<?php

namespace App\Support\GameData\Importers;

use App\Models\Faction;
use App\Models\Unit;
use App\Support\GameData\TableImporter;
use App\Support\GameData\TsvReader;

/**
 * Fills faction_unit: per-faction exceptions to the race roster (option A).
 * allowed = true adds a unit the race roster doesn't have; false removes one
 * it does. Must run after FactionImporter and UnitImporter.
 */
class FactionUnitImporter extends TableImporter
{
    protected bool $timestamps = false;

    protected function table(): string   { return 'faction_unit'; }
    protected function uniqueBy(): array { return ['faction_id', 'unit_id']; }

    protected function rows(): \Generator
    {
        $factionIds = Faction::pluck('id', 'key')->all();
        $unitIds    = Unit::pluck('id', 'key')->all();

        $pairs = [];

        foreach (TsvReader::rows($this->path('units_to_exclusive_faction_permissions_table.tsv')) as $r) {
            $factionId = $factionIds[$r['faction']] ?? null; // only playable factions are imported
            $unitId    = $unitIds[$r['key']] ?? null;

            if ($factionId === null || $unitId === null) {
                $this->skipped++;
                continue;
            }

            $pairs["{$factionId}:{$unitId}"] = [
                'faction_id' => $factionId,
                'unit_id'    => $unitId,
                'allowed'    => $r['allowed'] === 'true',
            ];
        }

        yield from $pairs;
    }
}