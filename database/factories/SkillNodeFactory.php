<?php

namespace Database\Factories;

use App\Models\SkillCategory;
use App\Models\SkillNode;
use App\Models\SkillTree;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
/**
 * @extends Factory<SkillNode>
 */
class SkillNodeFactory extends Factory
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
            'skill_tree_id' => SkillTree::factory(),
            'skill_category_id' => SkillCategory::query()->inRandomOrder('')->value('id'),
            'key' => 'test_skill_' . Str::slug($name, '_'),
            'name' => Str::title($name),
            'description' => fake()->sentence(),
            'icon_path' => null,
            'tier' => fake()->numberBetween(0, 5),
            'points_cost' => 1,
            'max_level' => 1,
        ];
    }
}
