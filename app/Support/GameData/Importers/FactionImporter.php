<?php

namespace App\Support\GameData\Importers;

use App\Models\Faction;
use App\Models\Race;
use App\Support\GameData\TableImporter;
use Illuminate\Support\Str;

/**
 * One row per playable (legendary lord) faction. Must run after RaceImporter.
 */
class FactionImporter extends TableImporter
{
    use PlayableFactions;

    /**
     * Lords whose unit key doesn't follow the naming convention below.
     * agent subtype => key of their land unit in the land_units loc.
     */
    private const LORD_UNIT_OVERRIDES = [
        'wh2_dlc10_def_crone_hellebron' => 'wh2_dlc10_def_cha_crone_0',
        'wh2_dlc11_cst_harkon' => 'wh2_dlc11_cst_cha_luthor_harkon_0',
        'wh2_dlc11_cst_noctilus' => 'wh2_dlc11_cst_inf_count_noctilus_0',
        'wh3_dlc24_tze_the_changeling' => 'wh3_dlc24_tze_cha_changeling',
        'wh3_dlc26_kho_arbaal_the_undefeated' => 'wh3_dlc26_kho_cha_arbaal',
        'wh3_dlc27_hef_aislinn' => 'wh3_dlc27_hef_cha_sea_lord_aislinn',
        'wh3_dlc29_nag_nagash' => 'wh3_dlc29_vmp_cha_nagash',
        'wh3_main_cth_miao_ying' => 'wh3_main_cth_cha_storm_dragon_0',
        'wh3_main_cth_zhao_ming' => 'wh3_main_cth_cha_iron_dragon_0',
        'wh3_main_dae_belakor' => 'wh3_main_dae_cha_be_lakor_0',
        'wh3_main_nur_kugath' => 'wh3_main_nur_cha_ku_gath_plaguefather_0',
        'wh_dlc01_chs_kholek_suneater' => 'wh_dlc01_chs_cha_kholek',
        'wh_dlc06_grn_wurrzag_da_great_prophet' => 'wh_dlc06_grn_cha_wurrzag_0',
        'wh_main_brt_louen_leoncouer' => 'wh_main_brt_cha_king_louen_leoncoeur_0',
        'wh_main_dwf_thorgrim_grudgebearer' => 'wh_main_dwf_cha_high_king_thorgrim_grudgebearer_1',
    ];

    protected function model(): string   { return Faction::class; }
    protected function uniqueBy(): array { return ['key']; }

    protected function rows(): \Generator
    {
        $raceIds = Race::pluck('id', 'key')->all();

        foreach ($this->playableFactions() as $key => ['faction' => $faction, 'leader' => $leader]) {
            $raceId = $raceIds[$faction['subculture']]
                ?? throw new \RuntimeException("{$key}: race {$faction['subculture']} not found (run RaceImporter first)");

            $name = $this->loc->get("factions_screen_name_{$key}", $key);

            yield [
                'race_id'             => $raceId,
                'key'                 => $key,
                'name'                => $name,
                'slug'                => Str::slug($name),
                'legendary_lord_name' => $this->lordName($leader['agent_subtype_record'] ?? null, $name),
            ];
        }
    }

    /**
     * The agent_subtypes loc only holds a generic title ("Legendary Lord"), not
     * the lord's name. The real name is the loc name of the lord's land unit.
     * There is no data link between the two, so this follows the game's naming
     * convention: wh_main_emp_karl_franz -> wh_main_emp_cha_karl_franz_0.
     *
     * Step 1 tries that exact key. Step 2 handles units that carry a title after
     * the name (alarielle -> alarielle_the_radiant_0) by taking the best key
     * that starts with it. Lords that break the convention completely fall back
     * to the faction name.
     */
    private function lordName(?string $subtype, string $fallback): string
    {
        if (!$subtype) {
            return $fallback;
        }

        $prefix = 'land_units_onscreen_name_';

        if ($override = self::LORD_UNIT_OVERRIDES[$subtype] ?? null) {
            if ($name = $this->loc->get($prefix . $override)) {
                return $name;
            }
        }

        $parts = explode('_', $subtype);

        if (count($parts) < 4) {
            return $fallback;
        }

        $tail = array_slice($parts, 3);
        if (($tail[0] ?? '') === 'cha') {
            array_shift($tail); // some subtypes already include it
        }

        $base   = implode('_', [...array_slice($parts, 0, 3), 'cha', ...$tail]);
        foreach (["{$base}_0", $base] as $unitKey) {
            if ($name = $this->loc->get($prefix . $unitKey)) {
                return $name;
            }
        }

        $matches = array_filter(
            $this->loc->keysStartingWith("{$prefix}{$base}_"),
            fn (string $k) => !str_ends_with($k, '_mp'),
        );

        // Prefer level-0 variants, then the shortest key.
        usort($matches, fn ($a, $b) => [!str_ends_with($a, '_0'), strlen($a)] <=> [!str_ends_with($b, '_0'), strlen($b)]);

        foreach ($matches as $key) {
            if ($name = $this->loc->get($key)) {
                return $name;
            }
        }

        return $fallback;
    }
}