<?php

namespace Database\Factories;

use App\Models\SkillCategory;
use App\Models\SkillEffect;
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

    /**
     * A multi-rank skill with one effect per level
     */
    public function ranked(int $levels = 3): static
    {
        return $this
            ->state(fn () => ['max_level' => $levels])
            ->afterCreating(function (SkillNode $node) use ($levels) {
                for ($level = 1; $level <= $levels; $level++) {
                    SkillEffect::factory()->create([
                        'skill_node_id' => $node->id,
                        'level' => $level,
                        'value' => $level * 4,
                    ]);
                }
            });
    }
}
