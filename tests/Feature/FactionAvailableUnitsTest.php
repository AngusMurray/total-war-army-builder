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

        $this->assertTrue(
            $this->faction->availableUnits()->whereKey($unit->id)->exists()
        );
    }

    public function test_includes_faction_exclusive_units(): void
    {
        $lord = Unit::factory()->lord()->create();

        $this->faction->units()->attach($lord->id, [
            'allowed' => true,
        ]);

        $this->assertTrue(
            $this->faction->availableUnits()->whereKey($lord->id)->exists()
        );
    }

    public function test_removes_units_the_faction_excludes(): void
    {
        $unit = Unit::factory()->create();
        $this->race->units()->attach($unit->id);

        $this->faction->units()->attach($unit->id, [
            'allowed' => false,
        ]);

        $this->assertFalse(
            $this->faction->availableUnits()->whereKey($unit->id)->exists()
        );
    }

    public function test_does_not_include_units_from_another_race(): void
    {
        $otherRace = Race::factory()->create();
        $outsider = Unit::factory()->create();

        $otherRace->units()->attach($outsider->id);

        $this->assertFalse(
            $this->faction->availableUnits()->whereKey($outsider->id)->exists()
        );
    }

    public function test_exclusive_unit_is_not_available_to_a_sibling_faction(): void
    {
        $sibling = Faction::factory()->for($this->race)->create();
        $lord = Unit::factory()->lord()->create();

        $this->faction->units()->attach($lord->id, [
            'allowed' => true,
        ]);

        $this->assertTrue(
            $this->faction->availableUnits()->whereKey($lord->id)->exists()
        );

        $this->assertFalse(
            $sibling->availableUnits()->whereKey($lord->id)->exists()
        );
    }
}
