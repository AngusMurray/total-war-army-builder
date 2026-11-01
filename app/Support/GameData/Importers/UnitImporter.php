<?php

namespace App\Support\GameData\Importers;

use App\Enums\UnitCaste;
use App\Enums\UnitCategory;
use App\Enums\UnitClass;
use App\Models\Unit;
use App\Support\GameData\TableImporter;
use App\Support\GameData\TsvReader;
use Illuminate\Support\Str;

class UnitImporter extends TableImporter
{
    protected function model(): string   { return Unit::class; }
    protected function uniqueBy(): array { return ['key']; }

    protected function rows(): \Generator
    {
        // Units to import: everything in custom battle, plus campaign-only units
        // that factions are granted in the exclusive permissions table.
        $wanted = [];
        foreach (TsvReader::rows($this->path('units_custom_battle_permissions_table.tsv')) as $r) {
            $wanted[$r['unit']] = true;
        }
        foreach (TsvReader::rows($this->path('units_to_exclusive_faction_permissions_table.tsv')) as $r) {
            $wanted[$r['key']] = true;
        }

        $land           = $this->index('land_units_table.tsv');
        $melee          = $this->index('melee_weapons_table.tsv');
        $missileWeapons = $this->index('missile_weapons_table.tsv');
        $projectiles    = $this->index('projectiles_table.tsv');

        foreach (TsvReader::rows($this->path('main_units_table.tsv')) as $m) {
            if (!isset($wanted[$m['unit']])) {
                continue;
            }

            $key = $m['unit'];
            $l = $land[$m['land_unit']]
                ?? throw new \RuntimeException("{$key}: land unit {$m['land_unit']} not found");

            $mw = $melee[$l['primary_melee_weapon']]
                ?? throw new \RuntimeException("{$key}: melee weapon {$l['primary_melee_weapon']} not found");

            $ms = null;
            if ($l['primary_missile_weapon'] !== '') {
                $weapon = $missileWeapons[$l['primary_missile_weapon']]
                    ?? throw new \RuntimeException("{$key}: missile weapon {$l['primary_missile_weapon']} not found");

                $ms = $projectiles[$weapon['default_projectile']]
                    ?? throw new \RuntimeException("{$key}: projectile {$weapon['default_projectile']} not found");
            }

            yield [
                'key'              => $key,
                'name'             => $this->loc->get("land_units_onscreen_name_{$m['land_unit']}", $key), // verify pattern once loc is exported
                'slug'             => Str::slug($key),
                'caste'            => UnitCaste::from($m['caste'])->value,
                'unit_class'       => UnitClass::tryFrom($l['class'])?->value,
                'unit_category'    => UnitCategory::from($l['category'])->value,

                'tier'             => (int) $m['tier'],
                'recruitment_cost' => (int) $m['recruitment_cost'],
                'upkeep_cost'      => (int) $m['upkeep_cost'],
                'multiplayer_cost' => (int) $m['multiplayer_cost'],
                'multiplayer_cap'  => (int) $m['multiplayer_cap'],
                'num_men'          => (int) $m['num_men'],

                'melee_attack'     => (int) $l['melee_attack'],
                'melee_defence'    => (int) $l['melee_defence'],
                'charge_bonus'     => (int) $l['charge_bonus'],
                'armour'           => preg_match('/(\d+)$/', $l['armour'], $a) ? (int) $a[1] : 0, // stopgap: parsed from key
                'model_hitpoints'  => (int) $l['bonus_hit_points'],                                // stopgap: see earlier note
                'accuracy'         => (int) $l['accuracy'],
                'ammo'             => (int) $l['primary_ammo'],
                'reload'           => (int) $l['reload'],

                'melee_damage'            => (int) $mw['damage'],
                'melee_ap_damage'         => (int) $mw['ap_damage'],
                'melee_bonus_vs_infantry' => (int) $mw['bonus_v_infantry'],
                'melee_bonus_vs_large'    => (int) $mw['bonus_v_large'],
                'melee_attack_interval'   => (float) $mw['melee_attack_interval'],
                'melee_is_magical'        => $mw['is_magical'] === 'true',

                'missile_damage'            => $ms ? (int) $ms['damage'] : null,
                'missile_ap_damage'         => $ms ? (int) $ms['ap_damage'] : null,
                'missile_range'             => $ms ? (int) $ms['effective_range'] : null,
                'missile_min_range'         => $ms ? (int) $ms['minimum_range'] : null,
                'missile_bonus_vs_infantry' => $ms ? (int) $ms['bonus_v_infantry'] : null,
                'missile_bonus_vs_large'    => $ms ? (int) $ms['bonus_v_large'] : null,
                'missile_projectile_number' => $ms ? (int) $ms['projectile_number'] : null,
                'missile_shots_per_volley'  => $ms ? (int) $ms['shots_per_volley'] : null,
                'missile_reload_time'       => $ms ? (float) $ms['base_reload_time'] : null,
                'missile_is_magical'        => $ms ? $ms['is_magical'] === 'true' : null,

                'is_monstrous'     => $m['is_monstrous'] === 'true',
            ];
        }
    }
}