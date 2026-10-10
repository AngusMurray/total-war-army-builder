<?php

namespace Tests\Feature;

use App\Models\SkillNode;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SkillNodeUnlockTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_root_node_is_always_unlocked(): void
    {
        $root = SkillNode::factory()->create();

        $this->assertTrue($root->isUnlockedBy(collect()));
    }

    public function test_any_requirement_needs_one_parent(): void
    {
        [$a, $b] = SkillNode::factory()->count(2)->create();
        $child = SkillNode::factory()->create();

        $child->parents()->attach($a->id, ['requirement_type' => 'any']);
        $child->parents()->attach($b->id, ['requirement_type' => 'any']);

        $this->assertFalse($child->isUnlockedBy(collect()));
        $this->assertTrue($child->isUnlockedBy(collect([$a->id])));
    }

    public function test_all_requirement_needs_every_parent(): void
    {
        [$a, $b] = SkillNode::factory()->count(2)->create();
        $child = SkillNode::factory()->create();

        $child->parents()->attach($a->id, ['requirement_type' => 'all']);
        $child->parents()->attach($b->id, ['requirement_type' => 'all']);

        $this->assertFalse($child->isUnlockedBy(collect([$a->id])));
        $this->assertTrue($child->isUnlockedBy(collect([$a->id, $b->id])));
    }
}