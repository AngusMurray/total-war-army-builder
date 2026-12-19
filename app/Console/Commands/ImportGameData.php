<?php

namespace App\Console\Commands;

use App\Support\GameData\Importers\FactionImporter;
use App\Support\GameData\Importers\FactionUnitImporter;
use App\Support\GameData\Importers\LegendaryLordImporter;
use App\Support\GameData\Importers\RaceImporter;
use App\Support\GameData\Importers\RaceUnitImporter;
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

        $loc = new LocLookup($dir . '/loc'); // folder of loc TSVs, optional

        foreach ([
            RaceImporter::class,
            FactionImporter::class,
            UnitImporter::class,
            RaceUnitImporter::class,
            FactionUnitImporter::class,
            LegendaryLordImporter::class,
        ] as $class) {
            $importer = new $class($dir, $loc);
            $count = $importer->import();

            $this->info(class_basename($class) . ": {$count} rows"
                . ($importer->skipped ? " ({$importer->skipped} skipped)" : ''));
        }

        return self::SUCCESS;
    }
}