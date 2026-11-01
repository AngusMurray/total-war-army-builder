<?php

namespace Database\Factories;

use App\Enums\UnitCaste;
use App\Enums\UnitCategory as EnumsUnitCategory;
use App\Enums\UnitClass as EnumsUnitClass;
use App\Models\Unit;
use App\Models\UnitCategory;
use App\Models\UnitClass;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
/**
 * @extends Factory<Unit>
 */
class UnitFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->words(3, true);

        return [
            'key' => 'test_unit_' . Str::slug($name, '_'),
            'name' => Str::title($name),
            'slug' => Str::slug($name),
            'caste' => fake()->randomElement(UnitCaste::cases()),
            // picks an existing lookup row if the reference seeders have run, otherwise null
            'unit_class' => fake()->randomElement(EnumsUnitClass::cases()),
            'unit_category' => fake()->randomElement(EnumsUnitCategory::cases()),
            'tier' => fake()->numberBetween(1, 5),
            'recruitment_cost' => fake()->numberBetween(300, 2000),
            'upkeep_cost' => fake()->numberBetween(50, 400),
            'num_men' => fake()->numberBetween(20, 160),
            'melee_attack' => fake()->numberBetween(20, 60),
            'melee_defence' => fake()->numberBetween(20, 60),
            'charge_bonus' => fake()->numberBetween(5, 60),
            'missile_attack' => 0,
            'armour' => fake()->numberBetween(0, 100),
            'model_hitpoints' => fake()->numberBetween(60, 200),
            'is_monstrous' => false,
            'can_fly' => false,
            'icon_path' => null,
        ];
    }

    public function lord(): static
    {
        return $this->state(fn () => [
            'caste' => UnitCaste::Lord,
            'recruitment_cost' => 0,
            'num_men' => 1,
            'melee_attack' => fake()->numberBetween(50, 80),
            'melee_defence' => fake()->numberBetween(40, 70),
        ]);
    }

    public function hero(): static
    {
        return $this->state(fn () => [
            'caste' => UnitCaste::Hero,
            'num_men' => 1,
        ]);
    }
}
