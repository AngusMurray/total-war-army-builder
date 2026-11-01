<?php

namespace App\Console\Commands;

use App\Support\GameData\Importers\UnitImporter;
use App\Support\GameData\LocLookup;
use Illuminate\Console\Command;

class ImportGameData extends Command
{
    protected $signature = 'game:import {version : folder under storage/app/game-data}';
    protected $description = 'Import TW:WH3 game data from RPFM TSV exports';

    public function handle(): int
    {
        $dir = storage_path('app/game-data/' . $this->argument('version'));

        if (!is_dir($dir)) {
            $this->error("No such folder: {$dir}");
            return self::FAILURE;
        }

        $loc = new LocLookup($dir . '/loc.tsv'); // optional for now

        foreach ([
            UnitImporter::class,
            // RaceImporter::class, RaceUnitImporter::class,
            // FactionImporter::class, FactionUnitImporter::class, later
        ] as $class) {
            $this->info(class_basename($class) . ': ' . (new $class($dir, $loc))->import() . ' rows');
        }

        return self::SUCCESS;
    }
}