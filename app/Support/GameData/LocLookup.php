<?php


namespace App\Support\GameData;

/**
 * Looks up display text from the game's localisation (loc) export.
 *
 * The game tables mostly store keys, not readable names. A unit row has a key
 * like "wh2_dlc09_skv_cha_tretch_craventail", and the name players actually
 * see lives in the loc files. This loads that key => text mapping once so the
 * importers can ask for a name by key.
 */
class LocLookup
{
    private array $map = [];

    public function __construct(?string $path = null)
    {
        /** 
         * The file is optional on purpose. If it's missing, every lookup falls back
         * to whatever default the caller passes, so the import still runs before
         * you've exported any loc files (names just show up as raw keys).
         */
        if ($path && is_file($path)) {
            foreach (TsvReader::rows($path) as $row) {
                $this->map[$row['key']] = $row['text'];
            }
        }
    }

    public function get(string $key, ?string $fallback = null): ?string
    {
        return $this->map[$key] ?? $fallback;
    }
}