<?php

namespace Tests\Feature;

use App\Enums\UnitCaste;
use App\Models\Army;
use App\Models\Faction;
use App\Models\Race;
use App\Models\SkillCategory;
use App\Models\SkillNode;
use App\Models\SkillTree;
use App\Models\Unit;
use App\Models\UnitCategory;
use App\Models\UnitClass;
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
     * these fail if a lookup migration is missing timestamps()
     */
    public function test_lookup_and_skill_factories_create_valid_records(): void
    {
        $this->assertModelExists(UnitClass::factory()->create());
        $this->assertModelExists(UnitCategory::factory()->create());
        $this->assertModelExists(SkillCategory::factory()->create());
        $this->assertModelExists(SkillTree::factory()->create());
    }
    
    /**
     * Assert that Lords have 0 recruitment cost have matching unit types. 
     */
        public function test_lord_state_sets_caste_and_zero_cost(): void
        {
            $lord = Unit::factory()->lord()->create();

            $this->assertSame(UnitCaste::Lord, $lord->caste);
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