<?php

namespace Database\Factories;

use App\Enums\UnitCaste;
use App\Enums\UnitCategory as EnumsUnitCategory;
use App\Enums\UnitClass as EnumsUnitClass;
use App\Models\Unit;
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

        $hasMissileWeapon = fake()->boolean(60);

        return [
            // Identification
            'key' => 'test_unit_' . Str::slug($name, '_'),
            'name' => Str::title($name),
            'slug' => Str::slug($name),
            'caste' => fake()->randomElement(UnitCaste::cases()),

            // Classification
            'unit_class' => fake()->randomElement(EnumsUnitClass::cases()),
            'unit_category' => fake()->randomElement(EnumsUnitCategory::cases()),

            // Costs and caps
            'tier' => fake()->numberBetween(0, 5),
            'recruitment_cost' => fake()->numberBetween(300, 2000),
            'upkeep_cost' => fake()->numberBetween(50, 400),
            'multiplayer_cost' => fake()->numberBetween(-50, 2000),
            'multiplayer_cap' => fake()->numberBetween(0, 10),
            'num_men' => fake()->numberBetween(20, 160),

            // Core stats
            'melee_attack' => fake()->numberBetween(20, 60),
            'melee_defence' => fake()->numberBetween(20, 60),
            'charge_bonus' => fake()->numberBetween(5, 60),
            'armour' => fake()->numberBetween(0, 100),
            'model_hitpoints' => fake()->numberBetween(60, 200),
            'accuracy' => fake()->numberBetween(0, 100),
            'ammo' => $hasMissileWeapon ? fake()->numberBetween(1, 30) : 0,
            'reload' => $hasMissileWeapon ? fake()->numberBetween(1, 15) : 0,

            // Melee weapon
            'melee_damage' => fake()->numberBetween(10, 50),
            'melee_ap_damage' => fake()->numberBetween(0, 30),
            'melee_bonus_vs_infantry' => fake()->numberBetween(0, 15),
            'melee_bonus_vs_large' => fake()->numberBetween(0, 15),
            'melee_attack_interval' => fake()->randomFloat(2, 1, 5),
            'melee_is_magical' => fake()->boolean(5),

            // Missile weapon
            'missile_damage' => $hasMissileWeapon ? fake()->numberBetween(10, 50) : null,
            'missile_ap_damage' => $hasMissileWeapon ? fake()->numberBetween(0, 30) : null,
            'missile_range' => $hasMissileWeapon ? fake()->numberBetween(50, 300) : null,
            'missile_min_range' => $hasMissileWeapon ? fake()->numberBetween(0, 30) : null,
            'missile_bonus_vs_infantry' => $hasMissileWeapon ? fake()->numberBetween(0, 15) : null,
            'missile_bonus_vs_large' => $hasMissileWeapon ? fake()->numberBetween(0, 15) : null,
            'missile_projectile_number' => $hasMissileWeapon ? fake()->numberBetween(1, 5) : null,
            'missile_shots_per_volley' => $hasMissileWeapon ? fake()->numberBetween(1, 5) : null,
            'missile_reload_time' => $hasMissileWeapon ? fake()->randomFloat(2, 1, 15) : null,
            'missile_is_magical' => $hasMissileWeapon ? fake()->boolean(5) : null,

            // Traits
            'is_monstrous' => fake()->boolean(10),
            'can_fly' => fake()->boolean(10),

            // Assets
            'icon_path' => null,
        ];
    }

    /**
     * Create a lord unit.
     */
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

    /**
     * Create a hero unit.
     */
    public function hero(): static
    {
        return $this->state(fn () => [
            'caste' => UnitCaste::Hero,
            'num_men' => 1,
        ]);
    }

    /**
     * Create a unit with a missile weapon.
     */
    public function withMissileWeapon(): static
    {
        return $this->state(fn () => [
            'missile_damage' => fake()->numberBetween(10, 50),
            'missile_ap_damage' => fake()->numberBetween(0, 30),
            'missile_range' => fake()->numberBetween(50, 300),
            'missile_min_range' => fake()->numberBetween(0, 30),
            'missile_bonus_vs_infantry' => fake()->numberBetween(0, 15),
            'missile_bonus_vs_large' => fake()->numberBetween(0, 15),
            'missile_projectile_number' => fake()->numberBetween(1, 5),
            'missile_shots_per_volley' => fake()->numberBetween(1, 5),
            'missile_reload_time' => fake()->randomFloat(2, 1, 15),
            'missile_is_magical' => fake()->boolean(5),
        ]);
    }

    /**
     * Create a unit without a missile weapon.
     */
    public function withoutMissileWeapon(): static
    {
        return $this->state(fn () => [
            'missile_damage' => null,
            'missile_ap_damage' => null,
            'missile_range' => null,
            'missile_min_range' => null,
            'missile_bonus_vs_infantry' => null,
            'missile_bonus_vs_large' => null,
            'missile_projectile_number' => null,
            'missile_shots_per_volley' => null,
            'missile_reload_time' => null,
            'missile_is_magical' => null,
            'ammo' => 0,
            'reload' => 0,
        ]);
    }
}