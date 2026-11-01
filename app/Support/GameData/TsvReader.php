<?php

namespace App\Support\GameData;

/**
 * Reads the TSV tables exported from RPFM.
 *
 * They aren't quite plain TSVs: line 1 is the column headers, but line 2 is a
 * metadata line (#table_name;version;path) that has to be skipped. Rows come
 * back one at a time as [header => value] arrays, so even the big tables never
 * sit in memory all at once.
 */
class TsvReader
{
    public static function rows(string $path): \Generator
    {
        $handle = fopen($path, 'r') ?: throw new \RuntimeException("Cannot open {$path}");

        // Strip only the newline, never tabs: trailing empty cells are real columns.
        $headers = explode("\t", rtrim(fgets($handle), "\r\n"));

        // RPFM metadata line (#table;version;path)
        fgets($handle); 

        // Start at 2 because we've already consumed two lines. This keeps the
        // line numbers in error messages matching what we should see in an editor.
        $line = 2;
        
        while (($raw = fgets($handle)) !== false) {
            $line++;
            $cells = explode("\t", rtrim($raw, "\r\n"));

            // A row with the wrong number of columns means something is off with
            // the export (or a stray tab in a value). Fail loudly rather than
            // quietly importing data that's shifted into the wrong columns.
            if (count($cells) !== count($headers)) {
                throw new \RuntimeException(
                    "{$path}:{$line} has " . count($cells) . ' columns, expected ' . count($headers)
                );
            }

            yield array_combine($headers, $cells);
        }

        fclose($handle);
    }
}