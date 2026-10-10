<?php

namespace Database\Factories;

use App\Models\SkillEffect;
use App\Models\SkillNode;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SkillEffect>
 */
class SkillEffectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $value = fake()->numberBetween(2, 20);

        return [
            'skill_node_id' => SkillNode::factory(),
            'level' => 1,
            'effect_key' => 'wh_main_effect_character_stat_melee_attack',
            'description' => "+{$value} Melee Attack",
            'value' => $value,
            'scope' => 'self',
        ];
    }

    public function army(): static
    {
        return $this->state(fn () => [
            'effect_key' => 'wh_main_effect_character_stat_aura_leadership_effect',
            'description' => 'Leadership aura',
            'scope' => 'army',
        ]);
    }
}
