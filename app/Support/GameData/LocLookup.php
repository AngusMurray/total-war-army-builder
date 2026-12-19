<?php

namespace App\Support\GameData;

/**
 * Looks up display text from the game's localisation (loc) exports.
 *
 * The game tables mostly store keys, not readable names. A unit row has a key
 * like "wh2_dlc09_skv_cha_tretch_craventail", and the name players actually
 * see lives in the loc files. This loads every key => text mapping once so the
 * importers can ask for a name by key.
 *
 * Pass either a single .tsv file or a folder: a folder loads every *.tsv in it
 * (sorted by name), so each RPFM loc export can be dropped in as its own file.
 */
class LocLookup
{
    private array $map = [];

    public function __construct(?string $path = null)
    {
        /**
         * Missing path is fine on purpose. Every lookup then falls back to
         * whatever default the caller passes, so the import still runs before
         * any loc files have been exported (names just show up as raw keys).
         */
        $files = match (true) {
            $path !== null && is_dir($path) => glob(rtrim($path, '/\\') . '/*.tsv') ?: [],
            $path !== null && is_file($path) => [$path],
            default => [],
        };

        sort($files);

        foreach ($files as $file) {
            foreach (TsvReader::rows($file) as $row) {
                // If a key appears in more than one file, the later file wins.
                $this->map[$row['key']] = $row['text'];
            }
        }
    }

    public function get(string $key, ?string $fallback = null): ?string
    {
        $text = $this->resolve($this->map[$key] ?? '');

        // Empty text counts as missing (the game leaves some entries blank).
        return $text !== '' ? $text : $fallback;
    }

    /**
     * Some entries are just a pointer to another key, written {{tr:other_key}}.
     * Follow those (a few levels deep at most) so callers get the real text.
     */
    private function resolve(string $text, int $depth = 0): string
    {
        if ($depth > 5 || !str_contains($text, '{{tr:')) {
            return $text;
        }

        return preg_replace_callback(
            '/\{\{tr:([^}]+)\}\}/',
            fn (array $m) => $this->resolve($this->map[$m[1]] ?? '', $depth + 1),
            $text,
        );
    }

    /** @return string[] every loaded key that starts with the given prefix */
    public function keysStartingWith(string $prefix): array
    {
        $out = [];

        foreach ($this->map as $key => $_) {
            if (str_starts_with($key, $prefix)) {
                $out[] = $key;
            }
        }

        return $out;
    }
}