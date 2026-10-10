<?php

namespace Tests\Feature;

use App\Models\Faction;
use App\Models\Race;
use App\Models\Unit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FactionAvailableUnitsTest extends TestCase
{
    use RefreshDatabase;

    private Race $race;
    private Faction $faction;

    protected function setUp(): void
    {
        parent::setUp();

        $this->race = Race::factory()->create();
        $this->faction = Faction::factory()->for($this->race)->create();
    }

    public function test_includes_units_from_the_race_roster(): void
    {
        $unit = Unit::factory()->create();
        $this->race->units()->attach($unit->id);

        $this->assertTrue($this->faction->availableUnits()->contains($unit));
    }

    public function test_includes_faction_exclusive_units(): void
    {
        $lord = Unit::factory()->lord()->create();
        $this->faction->exclusiveUnits()->attach($lord->id, ['permission' => 'include']);

        $this->assertTrue($this->faction->availableUnits()->contains($lord));
    }

    public function test_removes_units_the_faction_excludes(): void
    {
        $unit = Unit::factory()->create();
        $this->race->units()->attach($unit->id);
        $this->faction->excludedUnits()->attach($unit->id, ['permission' => 'exclude']);

        $this->assertFalse($this->faction->availableUnits()->contains($unit));
    }

    public function test_does_not_include_units_from_another_race(): void
    {
        $otherRace = Race::factory()->create();
        $outsider = Unit::factory()->create();
        $otherRace->units()->attach($outsider->id);

        $this->assertFalse($this->faction->availableUnits()->contains($outsider));
    }

    public function test_exclusive_unit_is_not_available_to_a_sibling_faction(): void
    {
        $sibling = Faction::factory()->for($this->race)->create();
        $lord = Unit::factory()->lord()->create();
        $this->faction->exclusiveUnits()->attach($lord->id, ['permission' => 'include']);

        $this->assertTrue($this->faction->availableUnits()->contains($lord));
        $this->assertFalse($sibling->availableUnits()->contains($lord));
    }
}