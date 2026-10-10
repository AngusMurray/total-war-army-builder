<?php

namespace Database\Factories;

use App\Models\Faction;
use App\Models\Race;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
/**
 * @extends Factory<Faction>
 */
class FactionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->words(2, true);

        return [
            'race_id' => Race::factory(),
            'key' => 'test_faction_' . Str::slug($name, '_'),
            'name' => Str::title($name),
            'legendary_lord_name' => fake()->name(),
            'slug' => Str::slug($name),
            'emblem_path' => null,
            'description' => fake()->sentence(),
        ];
    }
}
