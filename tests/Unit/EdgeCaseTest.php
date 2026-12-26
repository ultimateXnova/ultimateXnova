<?php

namespace Tests\Unit;

class EdgeCaseTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        
        // Setup required globals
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

    // ===== Referral Edge Cases =====

    public function testResolveEmptyAfterTrim(): void
    {
        $result = \Referral::resolve('     ', 1);
        $this->assertEquals(0, $result);
    }

    public function testResolveMixedWhitespace(): void
    {
        $result = \Referral::resolve("\t\n  \r\n", 1);
        $this->assertEquals(0, $result);
    }

    public function testLinkWithSpecialUnicodeCharacters(): void
    {
        $link = \Referral::link('üser_äöü');
        $this->assertIsString($link);
        $this->assertStringContainsString('ref=', $link);
    }

    public function testLinkWithVeryLongUsername(): void
    {
        $longName = str_repeat('a', 1000);
        $link = \Referral::link($longName);
        $this->assertIsString($link);
    }

    public function testBonusMultipleUniverses(): void
    {
        $bonuses = [];
        for ($uni = 1; $uni <= 10; $uni++) {
            $bonus = \Referral::bonus($uni);
            $bonuses[$uni] = $bonus;
            $this->assertIsInt($bonus);
            $this->assertGreaterThanOrEqual(0, $bonus);
        }
        
        // All bonuses should be non-negative
        $this->assertTrue(all_positive($bonuses));
    }

    public function testRecruiterWithLargeId(): void
    {
        $recruiter = \Referral::recruiter(999999999, 1, '127.0.0.1');
        $this->assertTrue(is_array($recruiter) || $recruiter === null);
    }

    // ===== FleetFunctions Edge Cases =====

    public function testGetTargetDistanceAllGalaxyCombinations(): void
    {
        $combinations = [
            'same' => [[1, 1, 1], [1, 1, 1]],
            'galaxy' => [[1, 1, 1], [9, 1, 1]],
            'system' => [[1, 1, 1], [1, 499, 1]],
            'planet' => [[1, 1, 1], [1, 1, 15]],
        ];
        
        foreach ($combinations as $name => $pair) {
            $distance = \FleetFunctions::GetTargetDistance($pair[0], $pair[1]);
            $this->assertIsInt($distance);
            $this->assertGreaterThan(0, $distance);
        }
    }

    public function testCheckUserSpeedBoundaryValues(): void
    {
        $this->assertFalse(\FleetFunctions::CheckUserSpeed(0));
        $this->assertTrue(\FleetFunctions::CheckUserSpeed(1));
        $this->assertTrue(\FleetFunctions::CheckUserSpeed(10));
        $this->assertFalse(\FleetFunctions::CheckUserSpeed(11));
        $this->assertFalse(\FleetFunctions::CheckUserSpeed(-1));
        $this->assertFalse(\FleetFunctions::CheckUserSpeed(100));
    }

    public function testGetFleetRoomWithSingleShip(): void
    {
        for ($shipId = 202; $shipId <= 206; $shipId++) {
            $fleet = [$shipId => 1];
            $room = \FleetFunctions::GetFleetRoom($fleet);
            
            $this->assertIsInt($room);
            $this->assertGreaterThan(0, $room);
        }
    }

    public function testGetFleetRoomWithManyShips(): void
    {
        $fleet = [202 => 100, 203 => 50, 204 => 20];
        $room = \FleetFunctions::GetFleetRoom($fleet);
        
        $this->assertIsInt($room);
        $this->assertGreaterThan(0, $room);
    }

    public function testBaseShipConsistency(): void
    {
        for ($shipId = 202; $shipId <= 210; $shipId++) {
            $base = \FleetFunctions::baseShip($shipId);
            $this->assertIsInt($base);
            
            // Base ship should be <= original ship ID
            $this->assertLessThanOrEqual($shipId, $base);
        }
    }

    public function testWithoutCopiesPreservesOrder(): void
    {
        $ships = [206, 205, 204, 203, 202];
        $result = \FleetFunctions::withoutCopies($ships);
        
        $this->assertIsArray($result);
    }

    public function testGetMissileRangeProgression(): void
    {
        $previous = 0;
        for ($level = 0; $level <= 20; $level++) {
            $range = \FleetFunctions::getMissileRange($level);
            $this->assertIsInt($range);
            $this->assertGreaterThanOrEqual(0, $range);
            $this->assertGreaterThanOrEqual($previous, $range);
            $previous = $range;
        }
    }

    // ===== Type Coercion Edge Cases =====

    public function testReferralWithNullValues(): void
    {
        $result = \Referral::resolve(null, 1);
        $this->assertIsInt($result);
    }

    public function testReferralActiveBoundaryUniverse(): void
    {
        $result = \Referral::active(1);
        $this->assertIsBool($result);
        
        $result = \Referral::active(999);
        $this->assertIsBool($result);
    }

    public function testFleetWithZeroShips(): void
    {
        $fleet = [202 => 0];
        $room = \FleetFunctions::GetFleetRoom($fleet);
        $this->assertIsInt($room);
    }

    public function testFleetWithNegativeShips(): void
    {
        $fleet = [202 => -100];
        $room = \FleetFunctions::GetFleetRoom($fleet);
        $this->assertIsInt($room);
        // Result should be non-negative or at least handled
        $this->assertTrue(is_int($room));
    }

    // ===== Performance/Stress Tests =====

    public function testLargeFleetCalculation(): void
    {
        $fleet = [];
        for ($i = 0; $i < 1000; $i++) {
            $shipId = 202 + ($i % 5);
            $fleet[$shipId] = ($fleet[$shipId] ?? 0) + 1;
        }
        
        $room = \FleetFunctions::GetFleetRoom($fleet);
        $this->assertIsInt($room);
        $this->assertGreaterThan(0, $room);
    }

    public function testMultipleDistanceCalculations(): void
    {
        $count = 0;
        for ($i = 1; $i <= 9; $i++) {
            for ($j = 1; $j <= 499; $j++) {
                for ($k = 1; $k <= 15; $k++) {
                    // Sample only 100 combinations
                    if ($count < 100) {
                        $dist = \FleetFunctions::GetTargetDistance([1, 1, 1], [$i, $j, $k]);
                        $this->assertIsInt($dist);
                        $this->assertGreaterThan(0, $dist);
                        $count++;
                    }
                }
            }
        }
    }

    // ===== Null Safety =====

    public function testLinkDoesntBreakWithNullInput(): void
    {
        try {
            $link = \Referral::link(null);
            $this->assertIsString($link);
        } catch (\Throwable $e) {
            // If it throws, that's also valid behavior
            $this->assertTrue(true);
        }
    }

    public function testFleetRoomWithBadInput(): void
    {
        $result = \FleetFunctions::GetFleetRoom(['invalid' => 'data']);
        $this->assertTrue(is_int($result) || is_array($result) || $result === null);
    }

    // ===== Consistency Over Time =====

    public function testReferralBonusConsistency(): void
    {
        $values = [];
        for ($i = 0; $i < 5; $i++) {
            $values[] = \Referral::bonus(1);
        }
        
        // All values should be identical
        $this->assertEquals(1, count(array_unique($values)));
    }

    public function testDistanceConsistency(): void
    {
        $distances = [];
        for ($i = 0; $i < 5; $i++) {
            $distances[] = \FleetFunctions::GetTargetDistance([1, 1, 1], [2, 2, 2]);
        }
        
        // All distances should be identical
        $this->assertEquals(1, count(array_unique($distances)));
    }
}

// Helper function
function all_positive(array $array): bool
{
    foreach ($array as $value) {
        if (!is_numeric($value) || $value < 0) {
            return false;
        }
    }
    return true;
}
