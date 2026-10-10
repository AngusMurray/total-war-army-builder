<?php

namespace Tests\Feature;

use App\Models\Army;
use App\Models\Race;
use App\Models\SkillNode;
use App\Models\Unit;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RelationshipTest extends TestCase
{
    use RefreshDatabase;

    public function test_skill_node_parents_and_children_point_the_right_way(): void
    {
        $parent = SkillNode::factory()->create();
        $child = SkillNode::factory()->create();

        $child->parents()->attach($parent->id, ['requirement_type' => 'any']);

        // easy to get backwards with a self-referencing pivot
        $this->assertTrue($child->parents->contains($parent));
        $this->assertTrue($parent->children->contains($child));
        $this->assertFalse($parent->parents->contains($child));
        $this->assertSame('any', $child->parents->first()->pivot->requirement_type);
    }

    public function test_army_units_exposes_pivot_columns(): void
    {
        $army = Army::factory()->create();
        $lord = Unit::factory()->lord()->create();

        $army->units()->attach($lord->id, ['quantity' => 1, 'is_general' => true]);

        $pivot = $army->units()->first()->pivot;

        $this->assertEquals(1, $pivot->quantity);
        $this->assertTrue((bool) $pivot->is_general);

        // fails until 'id' is listed in Army::units()->withPivot([...])
        $this->assertNotNull($pivot->id);
    }

    public function test_soft_deleting_an_army_keeps_its_units_and_can_be_restored(): void
    {
        $army = Army::factory()->create();
        $army->units()->attach(Unit::factory()->create()->id);

        $army->delete();

        $this->assertSoftDeleted($army);
        $this->assertNull(Army::find($army->id));
        $this->assertDatabaseHas('army_units', ['army_id' => $army->id]); 

        $army->restore();

        $this->assertNotNull(Army::find($army->id));
        $this->assertCount(1, $army->units);
    }

    public function test_force_deleting_an_army_cascades_to_its_units(): void
    {
        $army = Army::factory()->create();
        $army->units()->attach(Unit::factory()->create()->id);

        // cascadeOnDelete only fires on a real DELETE, not a soft delete
        $army->forceDelete();

        $this->assertDatabaseMissing('army_units', ['army_id' => $army->id]);
    }

    public function test_a_unit_cannot_be_on_a_races_roster_twice(): void
    {
        $race = Race::factory()->create();
        $unit = Unit::factory()->create();

        $race->units()->attach($unit->id);

        $this->expectException(QueryException::class);
        $race->units()->attach($unit->id);
    }
}