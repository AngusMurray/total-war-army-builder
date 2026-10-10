<?php

namespace Tests\Feature;

use App\Models\Army;
use App\Models\Faction;
use App\Models\Race;
use App\Models\SkillNode;
use App\Models\Unit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FactoriesTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Assert that factories create valid records in the database
     */
    public function test_every_factory_creates_a_valid_record(): void
    {
        $this->assertModelExists(Race::factory()->create());
        $this->assertModelExists(Faction::factory()->create());
        $this->assertModelExists(Unit::factory()->create());
        $this->assertModelExists(Unit::factory()->lord()->create());
        $this->assertModelExists(Unit::factory()->hero()->create());
        $this->assertModelExists(Army::factory()->create());
    }

    /**
     * Assert that Lords have 0 recruitment cost have matching unit types. 
     */
    public function test_lord_state_sets_type_and_zero_cost(): void
    {
        $lord = Unit::factory()->lord()->create();

        $this->assertSame('lord', $lord->unit_type);
        $this->assertSame(0, $lord->recruitment_cost);
    }

    /**
     * Assert that skill nodes create one affect per level
     */
    public function test_ranked_skill_node_creates_one_effect_per_level(): void
    {
        $node = SkillNode::factory()->ranked(3)->create();

        $this->assertSame(3, $node->max_level);
        $this->assertCount(3, $node->effects);
        $this->assertEquals([1, 2, 3], $node->effects->pluck('level')->sort()->values()->all());
    }
}