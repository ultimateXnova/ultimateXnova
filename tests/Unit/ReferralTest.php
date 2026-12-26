<?php

namespace Tests\Unit;

use Referral;
use PHPUnit\Framework\MockObject\MockObject;

class ReferralTest extends TestCase
{
    // ===== Active Tests =====

    public function testActiveReturnsBooleanWhenInactive(): void
    {
        $result = Referral::active(1);
        $this->assertIsBool($result);
    }

    // ===== Bonus Tests =====

    public function testBonusReturnsNonNegativeInteger(): void
    {
        $bonus = Referral::bonus(1);
        $this->assertIsInt($bonus);
        $this->assertGreaterThanOrEqual(0, $bonus);
    }

    public function testBonusAlwaysReturnsZeroOrPositive(): void
    {
        // Test multiple universes
        for ($uni = 1; $uni <= 5; $uni++) {
            $bonus = Referral::bonus($uni);
            $this->assertGreaterThanOrEqual(0, $bonus, "Bonus for universe $uni should be >= 0");
        }
    }

    // ===== Link Tests =====

    public function testLinkContainsRefParameter(): void
    {
        $link = Referral::link('testuser');
        $this->assertStringContainsString('ref=', $link);
    }

    public function testLinkContainsUsername(): void
    {
        $username = 'testuser123';
        $link = Referral::link($username);
        $this->assertStringContainsString('testuser', $link);
    }

    public function testLinkEncodesSpecialCharacters(): void
    {
        // Space should be encoded as %20
        $link = Referral::link('test user');
        $this->assertStringContainsString('%20', $link);
    }

    public function testLinkWithSpecialCharacters(): void
    {
        $link = Referral::link('user@domain.com');
        $this->assertStringContainsString('ref=', $link);
        $this->assertNotEmpty($link);
    }

    public function testLinkReturnsString(): void
    {
        $link = Referral::link('test');
        $this->assertIsString($link);
    }

    // ===== Resolve Tests =====

    public function testResolveEmptyStringReturnsZero(): void
    {
        $id = Referral::resolve('', 1);
        $this->assertEquals(0, $id);
    }

    public function testResolveWhitespaceOnlyReturnsZero(): void
    {
        $id = Referral::resolve('   ', 1);
        $this->assertEquals(0, $id);
    }

    public function testResolveReturnsIntegerOrZero(): void
    {
        $id = Referral::resolve('anything', 1);
        $this->assertIsInt($id);
        $this->assertGreaterThanOrEqual(0, $id);
    }

    public function testResolveTrimmsWhitespace(): void
    {
        // Both should return same result
        $id1 = Referral::resolve('  test  ', 1);
        $id2 = Referral::resolve('test', 1);
        $this->assertEquals($id1, $id2);
    }

    public function testResolveWithNumericString(): void
    {
        $id = Referral::resolve('123', 1);
        $this->assertIsInt($id);
    }

    // ===== Recruiter Tests =====

    public function testRecruiterWithZeroIdReturnsNull(): void
    {
        $recruiter = Referral::recruiter(0, 1, '192.168.1.1');
        $this->assertNull($recruiter);
    }

    public function testRecruiterWithNegativeIdReturnsNull(): void
    {
        $recruiter = Referral::recruiter(-1, 1, '192.168.1.1');
        $this->assertNull($recruiter);
    }

    public function testRecruiterReturnsArrayOrNull(): void
    {
        $recruiter = Referral::recruiter(999999, 1, '192.168.1.1');
        $this->assertTrue(
            is_array($recruiter) || $recruiter === null,
            'recruiter should return array or null'
        );
    }

    public function testRecruiterAcceptsValidParameters(): void
    {
        $result = Referral::recruiter(1, 1, '127.0.0.1');
        $this->assertTrue(is_array($result) || $result === null);
    }

    // ===== OnRegister Tests =====

    public function testOnRegisterReturnsBooleanValue(): void
    {
        $result = Referral::onRegister(999999, 0, 1, '192.168.1.1');
        $this->assertIsBool($result);
    }

    public function testOnRegisterWithZeroRecruiterReturnsFalse(): void
    {
        // Invalid recruiter (0) should return false
        $result = Referral::onRegister(999999, 0, 1, '192.168.1.1');
        $this->assertFalse($result);
    }

    public function testOnRegisterWithNegativeRecruiterReturnsFalse(): void
    {
        // Invalid recruiter (-1) should return false
        $result = Referral::onRegister(999999, -1, 1, '192.168.1.1');
        $this->assertFalse($result);
    }

    // ===== Type Safety Tests =====

    public function testActiveAcceptsInteger(): void
    {
        $result = Referral::active(1);
        $this->assertIsBool($result);
    }

    public function testBonusAcceptsInteger(): void
    {
        $result = Referral::bonus(1);
        $this->assertIsInt($result);
    }

    public function testLinkAcceptsString(): void
    {
        $result = Referral::link('test');
        $this->assertIsString($result);
    }

    public function testResolveAcceptsStringAndInteger(): void
    {
        $result = Referral::resolve('test', 1);
        $this->assertIsInt($result);
    }

    public function testRecruiterAcceptsCorrectTypes(): void
    {
        $result = Referral::recruiter(1, 1, '127.0.0.1');
        $this->assertTrue(is_array($result) || $result === null);
    }

    public function testOnRegisterAcceptsCorrectTypes(): void
    {
        $result = Referral::onRegister(1, 1, 1, '127.0.0.1');
        $this->assertIsBool($result);
    }
}
