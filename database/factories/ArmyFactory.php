<?php

namespace Database\Factories;

use App\Models\Army;
use App\Models\Faction;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
/**
 * @extends Factory<Army>
 */
class ArmyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
   public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'faction_id' => Faction::factory(),
            'name' => Str::title(fake()->words(3, true)),
            'points_limit' => null,
        ];
    }
}
