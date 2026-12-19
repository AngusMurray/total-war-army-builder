<?php

namespace App\Support\GameData;

use Illuminate\Support\Facades\DB;

/**
 * Shared code for every importer.
 *
 * A concrete importer only has to say three things: which model (or plain
 * table) it fills, which column(s) identify a row, and how to produce the rows
 * (rows()). Everything else (batching, upserting, the transaction) lives here
 * so each importer stays short and only contains the game-specific mapping.
 */
abstract class TableImporter
{
    protected int $chunkSize = 200;

    /** Set false for tables with no created_at / updated_at columns (pivots). */
    protected bool $timestamps = true;

    /** Insert rows that don't exist yet and never touch existing ones. */
    protected bool $insertOnly = false;

    /** Source rows an importer chose to skip; shown by game:import. */
    public int $skipped = 0;

    public function __construct(
        protected string $dir,
        protected LocLookup $loc,
    ) {}

    /** @return class-string<\Illuminate\Database\Eloquent\Model> */
    protected function model(): string
    {
        throw new \LogicException(static::class . ' must define model() or table()');
    }

    /** Plain table name, for pivot tables that have no model. */
    protected function table(): ?string
    {
        return null;
    }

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
        $stamps = $this->timestamps ? ['created_at' => $now, 'updated_at' => $now] : [];

        DB::transaction(function () use (&$count, &$buffer, $stamps) {
            foreach ($this->rows() as $row) {
                $buffer[] = $row + $stamps;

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

        $query = $this->table() ? DB::table($this->table()) : ($this->model())::query();

        if ($this->insertOnly) {
            $query->insertOrIgnore($rows);

            return count($rows);
        }

        $update = array_values(array_diff(array_keys($rows[0]), $this->uniqueBy(), ['created_at']));
        $query->upsert($rows, $this->uniqueBy(), $update);

        return count($rows);
    }
}