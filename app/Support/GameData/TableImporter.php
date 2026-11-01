<?php

namespace App\Support\GameData;

use Illuminate\Support\Facades\DB;

/**
 * Shared code for every importer.
 *
 * A concrete importer only has to say three things: which model it fills, which
 * column(s) identify a row, and how to produce the rows (rows()). Everything
 * else (batching, upserting, the transaction) lives here so each importer
 * stays short and only contains the game-specific mapping.
 */
abstract class TableImporter
{
    protected int $chunkSize = 200;

    public function __construct(
        protected string $dir,
        protected LocLookup $loc,
    ) {}

    /** @return class-string<\Illuminate\Database\Eloquent\Model> */
    abstract protected function model(): string;

    /** Columns that identify a row across re-imports */
    abstract protected function uniqueBy(): array;

    /** Yield DB-ready arrays (plain values, not enums: upsert bypasses casts) */
    abstract protected function rows(): \Generator;

    protected function path(string $file): string
    {
        return "{$this->dir}/{$file}";
    }

    /** Read a whole TSV into an array keyed by one column. */
    protected function index(string $file, string $column = 'key'): array
    {
        $out = [];
        foreach (TsvReader::rows($this->path($file)) as $row) {
            $out[$row[$column]] = $row;
        }

        return $out;
    }

    public function import(): int
    {
        $count = 0;
        $buffer = [];
        $now = now();

        DB::transaction(function () use (&$count, &$buffer, $now) {
            foreach ($this->rows() as $row) {
                $buffer[] = $row + ['created_at' => $now, 'updated_at' => $now];

                if (count($buffer) >= $this->chunkSize) {
                    $count += $this->flush($buffer);
                    $buffer = [];
                }
            }

            $count += $this->flush($buffer);
        });

        return $count;
    }

    private function flush(array $rows): int
    {
        if (!$rows) {
            return 0;
        }

        $update = array_values(array_diff(array_keys($rows[0]), $this->uniqueBy(), ['created_at']));
        ($this->model())::upsert($rows, $this->uniqueBy(), $update);

        return count($rows);
    }
}