<?php

namespace App\Support\GameData\Importers;

use App\Support\GameData\TsvReader;

/**
 * Shared by RaceImporter and FactionImporter so both agree on which factions
 * the app cares about: the ones with a legendary lord on the frontend
 * "choose your lord" screen (frontend_faction_leaders).
 *
 * Needs: factions_table.tsv, frontend_faction_leaders_table.tsv
 */
trait PlayableFactions
{
    /**
     * @return array<string, array{faction: array, leader: array}> keyed by faction key
     */
    protected function playableFactions(): array
    {
        $factions = $this->index('factions_table.tsv');
        $out = [];

        foreach (TsvReader::rows($this->path('frontend_faction_leaders_table.tsv')) as $leader) {
            $key = $leader['faction'];

            // Skip the prologue/tutorial campaign factions
            if (str_starts_with($key, 'wh3_prologue')) {
                continue;
            }

            $faction = $factions[$key]
                ?? throw new \RuntimeException("frontend_faction_leaders references unknown faction {$key}");

            // If a faction lists more than one frontend leader, the first one wins.
            $out[$key] ??= ['faction' => $faction, 'leader' => $leader];
        }

        return $out;
    }
}