<?php

namespace App\Support\GameData\Importers;

use App\Models\Race;
use App\Models\Unit;
use App\Support\GameData\TableImporter;
use App\Support\GameData\TsvReader;

/**
 * Fills race_unit: the baseline roster for each race.
 *
 * units_custom_battle_permissions lists units per *faction*. We roll each
 * faction up to its race (via the factions table's subculture), so a race's
 * roster is the union of what its factions can field. Must run after
 * RaceImporter and UnitImporter.
 */
class RaceUnitImporter extends TableImporter
{
    protected bool $timestamps = false;

    protected function table(): string   { return 'race_unit'; }
    protected function uniqueBy(): array { return ['race_id', 'unit_id']; }

    protected function rows(): \Generator
    {
        $factions = $this->index('factions_table.tsv');
        $raceIds  = Race::pluck('id', 'key')->all();
        $unitIds  = Unit::pluck('id', 'key')->all();

        $pairs = [];

        foreach (TsvReader::rows($this->path('units_custom_battle_permissions_table.tsv')) as $r) {
            $faction = $factions[$r['faction']]
                ?? throw new \RuntimeException("custom battle permissions reference unknown faction {$r['faction']}");

            $raceId = $raceIds[$faction['subculture']] ?? null; // races only exist for playable subcultures
            $unitId = $unitIds[$r['unit']] ?? null;

            if ($raceId === null || $unitId === null) {
                $this->skipped++;
                continue;
            }

            $general   = $r['general_unit'] === 'true';
            $exclusive = $r['campaign_exclusive'] === 'true';
            $k = "{$raceId}:{$unitId}";

            // Several factions of one race can list the same unit: merge them.
            // General if any faction treats it as one; campaign-exclusive only
            // if every faction does.
            $pairs[$k] = isset($pairs[$k])
                ? [
                    'race_id'            => $raceId,
                    'unit_id'            => $unitId,
                    'is_general'         => $pairs[$k]['is_general'] || $general,
                    'campaign_exclusive' => $pairs[$k]['campaign_exclusive'] && $exclusive,
                ]
                : [
                    'race_id'            => $raceId,
                    'unit_id'            => $unitId,
                    'is_general'         => $general,
                    'campaign_exclusive' => $exclusive,
                ];
        }

        yield from $pairs;
    }
}