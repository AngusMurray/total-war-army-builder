<?php

namespace App\Support\GameData\Importers;

use App\Models\Race;
use App\Support\GameData\TableImporter;
use Illuminate\Support\Str;


class RaceImporter extends TableImporter
{
    use PlayableFactions;

    protected function model(): string
    { 
        return Race::class; 
    }
    
    protected function uniqueBy(): array 
    { 
        return ['key']; 
    }

    protected function rows(): \Generator
    {
        $seen = [];

        foreach ($this->playableFactions() as ['faction' => $faction]) {
            $key = $faction['subculture'];

            if (isset($seen[$key])) {
                continue;
            }
            $seen[$key] = true;

            // loc key checked against the cultures_subcultures loc export
            $name = $this->loc->get("cultures_subcultures_name_{$key}", $key);

            yield [
                'key'  => $key,
                'name' => $name,
                'slug' => Str::slug($name),
            ];
        }
    }
}