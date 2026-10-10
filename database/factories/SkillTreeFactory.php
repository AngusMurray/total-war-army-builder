<?php

namespace Database\Factories;

use App\Models\SkillTree;
use App\Models\Unit;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
/**
 * @extends Factory<SkillTree>
 */
class SkillTreeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'unit_id' => Unit::factory()->lord(),
            'name' => Str::title(fake()->words(2, true)) . ' Skills',
        ];
    }
}
