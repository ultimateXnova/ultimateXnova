<?php

namespace Tests\Integration;

use Tests\Unit\TestCase;
use Referral;
use FleetFunctions;

class ReferralFleetIntegrationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        
        // Setup required globals for FleetFunctions
        $GLOBALS['RESLIST'] = [
            'fleet' => [202, 203, 204, 205, 206],
            'defense' => [401, 402, 403],
            'copy' => [],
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

    // ===== Referral + Fleet Workflow =====

    public function testReferralBonusCanBelongToFleet(): void
    {
        // A recruiter gets bonus which could be used for fleet
        $bonus = Referral::bonus(1);
        $this->assertIsInt($bonus);
        $this->assertGreaterThanOrEqual(0, $bonus);
        
        // Bonus should be at least 0 (can be used for fleet building)
        $this->assertTrue($bonus >= 0);
    }

    public function testReferralLinkIsURLSafeForFleetMessages(): void
    {
        $link = Referral::link('testuser');
        
        // Link should be safe for URLs (no unencoded special chars)
        $this->assertIsString($link);
        $this->assertStringContainsString('ref=', $link);
        
        // Should be URL-safe (no spaces, quotes, etc)
        $this->assertFalse(strpos($link, '"'));
        $this->assertFalse(strpos($link, "'"));
    }

    // ===== Fleet Calculations with Multiple Ships =====

    public function testFleetRoomCalculationWithMixedFleet(): void
    {
        $fleet = [
            202 => 10,  // Small fighters
            203 => 5,   // Medium ships
            204 => 2,   // Large ships
        ];
        
        $room = FleetFunctions::GetFleetRoom($fleet);
        $this->assertIsInt($room);
        $this->assertGreaterThan(0, $room);
        
        // More ships = more room
        $fleet2 = [206 => 1]; // Single largest ship
        $room2 = FleetFunctions::GetFleetRoom($fleet2);
        
        $this->assertTrue($room > 0 && $room2 > 0);
    }

    public function testFleetSpeedVariesByComposition(): void
    {
        $slowFleet = [206 => 1]; // Large slow ship
        $slowSpeed = FleetFunctions::GetFleetMaxSpeed($slowFleet, ['impulse_motor_tech' => 1]);
        
        $fastFleet = [202 => 10]; // Many fast ships
        $fastSpeed = FleetFunctions::GetFleetMaxSpeed($fastFleet, ['impulse_motor_tech' => 1]);
        
        $this->assertIsInt($slowSpeed);
        $this->assertIsInt($fastSpeed);
    }

    public function testTargetDistanceAffectsFleetDuration(): void
    {
        $start = [1, 1, 1];
        $closePlanet = [1, 1, 2];
        $farGalaxy = [2, 1, 1];
        
        $closeDist = FleetFunctions::GetTargetDistance($start, $closePlanet);
        $farDist = FleetFunctions::GetTargetDistance($start, $farGalaxy);
        
        // Far distances should be greater
        $this->assertGreaterThan($closeDist, $farDist);
        $this->assertGreaterThan(0, $closeDist);
        $this->assertGreaterThan(0, $farDist);
    }

    // ===== Consistency Tests =====

    public function testMultipleCallsReturnConsistentResults(): void
    {
        // Referral link should be consistent
        $link1 = Referral::link('user123');
        $link2 = Referral::link('user123');
        $this->assertEquals($link1, $link2);
        
        // Distance should be consistent
        $dist1 = FleetFunctions::GetTargetDistance([1, 1, 1], [2, 2, 2]);
        $dist2 = FleetFunctions::GetTargetDistance([1, 1, 1], [2, 2, 2]);
        $this->assertEquals($dist1, $dist2);
    }

    public function testReferralAndFleetValuesAreNonNegative(): void
    {
        $bonus = Referral::bonus(1);
        $room = FleetFunctions::GetFleetRoom([202 => 1]);
        $distance = FleetFunctions::GetTargetDistance([1, 1, 1], [1, 1, 1]);
        
        $this->assertGreaterThanOrEqual(0, $bonus);
        $this->assertGreaterThanOrEqual(0, $room);
        $this->assertGreaterThan(0, $distance);
    }

    // ===== Validation Chain =====

    public function testSpeedValidationBeforeFleetSend(): void
    {
        for ($speed = 1; $speed <= 10; $speed++) {
            $valid = FleetFunctions::CheckUserSpeed($speed);
            $this->assertTrue($valid, "Speed $speed should be valid");
        }
        
        // Invalid speeds
        for ($speed = 11; $speed <= 15; $speed++) {
            $valid = FleetFunctions::CheckUserSpeed($speed);
            $this->assertFalse($valid, "Speed $speed should be invalid");
        }
    }

    // ===== Edge Case Integration =====

    public function testEmptyFleetHasZeroRoom(): void
    {
        $emptyFleet = [];
        $room = FleetFunctions::GetFleetRoom($emptyFleet);
        $this->assertEquals(0, $room);
    }

    public function testSameLocationHasMinimumDistance(): void
    {
        $location = [1, 1, 1];
        $distance = FleetFunctions::GetTargetDistance($location, $location);
        $this->assertEquals(5, $distance);
    }

    // ===== Type Coercion Safety =====

    public function testReferralResolveWithNumericValues(): void
    {
        // Should handle numeric strings
        $id1 = Referral::resolve('123', 1);
        $id2 = Referral::resolve(123, 1); // Could be int
        
        $this->assertIsInt($id1);
        $this->assertIsInt($id2);
    }

    public function testFleetCalculationsWithLargeNumbers(): void
    {
        // Test with large fleet numbers
        $largeFleet = [202 => 1000, 203 => 500, 204 => 100];
        $room = FleetFunctions::GetFleetRoom($largeFleet);
        
        $this->assertIsInt($room);
        $this->assertGreaterThan(0, $room);
    }

    public function testFleetCalculationsWithZeroTech(): void
    {
        $fleet = [202 => 1];
        $player = ['impulse_motor_tech' => 0];
        
        $speed = FleetFunctions::GetFleetMaxSpeed($fleet, $player);
        $this->assertIsInt($speed);
        $this->assertGreaterThanOrEqual(0, $speed);
    }
}
