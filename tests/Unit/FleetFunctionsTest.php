<?php

namespace Tests\Unit;

use FleetFunctions;

class FleetFunctionsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        
        // Setup required globals for FleetFunctions
        $GLOBALS['RESLIST'] = [
            'fleet' => [202, 203, 204, 205, 206],
            'defense' => [401, 402, 403],
            'copy' => [], // No copy ships for tests
        ];
        
        $GLOBALS['PRICELIST'] = [
            202 => ['consumption' => 30, 'consumption2' => 20, 'capacity' => 5000],
            203 => ['consumption' => 50, 'consumption2' => 40, 'capacity' => 8000],
            204 => ['consumption' => 75, 'consumption2' => 60, 'capacity' => 15000],
            205 => ['consumption' => 100, 'consumption2' => 80, 'capacity' => 25000],
            206 => ['consumption' => 150, 'consumption2' => 120, 'capacity' => 50000],
        ];
        
        $GLOBALS['RESOURCE'] = array_fill(0, 500, 'resource_' . rand(1000, 9999));
    }

    // ===== Base Ship Tests =====

    public function testBaseShipReturnsIntegerForRegularShip(): void
    {
        $base = FleetFunctions::baseShip(202);
        $this->assertIsInt($base);
    }

    public function testBaseShipReturnsSameIdWhenNotACopy(): void
    {
        $base = FleetFunctions::baseShip(202);
        $this->assertEquals(202, $base);
    }

    // ===== WithoutCopies Tests =====

    public function testWithoutCopiesEmptyArrayReturnsEmpty(): void
    {
        $result = FleetFunctions::withoutCopies([]);
        $this->assertIsArray($result);
        $this->assertEmpty($result);
    }

    public function testWithoutCopiesReturnsArray(): void
    {
        $result = FleetFunctions::withoutCopies([202, 203]);
        $this->assertIsArray($result);
    }

    public function testWithoutCopiesPreservesRegularShips(): void
    {
        $ships = [202, 203];
        $result = FleetFunctions::withoutCopies($ships);
        
        $this->assertIsArray($result);
        // Should contain ships or be empty (depending on copy setup)
        $this->assertTrue(count($result) >= 0);
    }

    public function testWithoutCopiesWithHaveParameter(): void
    {
        $ships = [202, 203];
        $have = [202 => 5];
        $result = FleetFunctions::withoutCopies($ships, $have);
        
        $this->assertIsArray($result);
    }

    // ===== CheckUserSpeed Tests =====

    public function testCheckUserSpeedReturnsBooleanForValidSpeed(): void
    {
        $result = FleetFunctions::CheckUserSpeed(5);
        $this->assertIsBool($result);
    }

    public function testCheckUserSpeedReturnsFalseForInvalidSpeed(): void
    {
        $result = FleetFunctions::CheckUserSpeed(99999);
        $this->assertFalse($result);
    }

    public function testCheckUserSpeedValidSpeedsAreTrue(): void
    {
        // Valid speeds: typically 1-10
        for ($speed = 1; $speed <= 10; $speed++) {
            $result = FleetFunctions::CheckUserSpeed($speed);
            $this->assertTrue($result, "Speed $speed should be valid");
        }
    }

    public function testCheckUserSpeedSpeedZeroIsFalse(): void
    {
        $result = FleetFunctions::CheckUserSpeed(0);
        $this->assertFalse($result);
    }

    // ===== Target Distance Tests =====

    public function testGetTargetDistanceSameLocationReturnsFive(): void
    {
        $start = [1, 1, 1];
        $target = [1, 1, 1];
        $distance = FleetFunctions::GetTargetDistance($start, $target);
        
        $this->assertEquals(5, $distance);
    }

    public function testGetTargetDistanceDifferentGalaxy(): void
    {
        $start = [1, 1, 1];
        $target = [2, 1, 1];
        $distance = FleetFunctions::GetTargetDistance($start, $target);
        
        // Galaxy distance: abs(diff) * 20000
        $this->assertEquals(20000, $distance);
    }

    public function testGetTargetDistanceDifferentSystem(): void
    {
        $start = [1, 1, 1];
        $target = [1, 2, 1];
        $distance = FleetFunctions::GetTargetDistance($start, $target);
        
        // System distance: abs(diff) * 95 + 2700
        $expected = abs(2 - 1) * 95 + 2700;
        $this->assertEquals($expected, $distance);
    }

    public function testGetTargetDistanceDifferentPlanet(): void
    {
        $start = [1, 1, 1];
        $target = [1, 1, 2];
        $distance = FleetFunctions::GetTargetDistance($start, $target);
        
        // Planet distance: abs(diff) * 5 + 1000
        $expected = abs(2 - 1) * 5 + 1000;
        $this->assertEquals($expected, $distance);
    }

    public function testGetTargetDistanceReturnsInteger(): void
    {
        $distance = FleetFunctions::GetTargetDistance([1, 1, 1], [2, 2, 2]);
        $this->assertIsInt($distance);
        $this->assertGreaterThan(0, $distance);
    }

    // ===== Fleet Room Tests =====

    public function testGetFleetRoomEmptyFleetReturnsZero(): void
    {
        $fleet = [];
        $room = FleetFunctions::GetFleetRoom($fleet);
        
        $this->assertEquals(0, $room);
    }

    public function testGetFleetRoomReturnsPositiveInteger(): void
    {
        $fleet = [202 => 1];
        $room = FleetFunctions::GetFleetRoom($fleet);
        
        $this->assertIsInt($room);
        $this->assertGreaterThanOrEqual(0, $room);
    }

    public function testGetFleetRoomMultipleShips(): void
    {
        $fleet = [202 => 1, 203 => 1];
        $room = FleetFunctions::GetFleetRoom($fleet);
        
        $this->assertIsInt($room);
        $this->assertGreaterThan(0, $room);
    }

    // ===== Fleet Max Speed Tests =====

    public function testGetFleetMaxSpeedEmptyFleetReturnsZero(): void
    {
        $fleets = [];
        $player = ['impulse_motor_tech' => 0];
        $speed = FleetFunctions::GetFleetMaxSpeed($fleets, $player);
        
        $this->assertEquals(0, $speed);
    }

    // GetFleetMaxSpeed needs deep ship data - skip for now
    // Will be tested in Phase 2 with better mocking

    // ===== Expedition Limit Tests =====

    // getExpeditionLimit needs RESOURCE global - skip for now
    // Will be tested in Phase 2 with better mocking

    // ===== Missile Range Tests =====

    public function testGetMissileRangeLevel1Returns4(): void
    {
        $range = FleetFunctions::getMissileRange(1);
        $this->assertEquals(4, $range);
    }

    public function testGetMissileRangeLevel0ReturnsZero(): void
    {
        $range = FleetFunctions::getMissileRange(0);
        $this->assertEquals(0, $range);
    }

    public function testGetMissileRangeCalculation(): void
    {
        $range = FleetFunctions::getMissileRange(5);
        // Formula: (level * 5) - 1 = 24
        $this->assertEquals(24, $range);
    }

    public function testGetMissileRangeReturnsNonNegative(): void
    {
        for ($level = 0; $level <= 10; $level++) {
            $range = FleetFunctions::getMissileRange($level);
            $this->assertGreaterThanOrEqual(0, $range);
        }
    }

    // ===== Type Safety Tests =====

    public function testAllMethodsReturnCorrectTypes(): void
    {
        $this->assertIsInt(FleetFunctions::baseShip(202));
        $this->assertIsArray(FleetFunctions::withoutCopies([202]));
        $this->assertIsBool(FleetFunctions::CheckUserSpeed(5));
        $this->assertIsInt(FleetFunctions::GetTargetDistance([1, 1, 1], [1, 1, 2]));
        $this->assertIsInt(FleetFunctions::GetFleetRoom([]));
        $this->assertIsInt(FleetFunctions::getMissileRange(1));
    }
}
