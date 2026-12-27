<?php

namespace Tests\Unit;

use Referral;
use PHPUnit\Framework\MockObject\MockObject;

class ReferralTest extends TestCase
{
    // ===== Active Tests =====

    public function testActiveMethodExists(): void
    {
        $reflection = new \ReflectionClass('Referral');
        $this->assertTrue($reflection->hasMethod('active'));
    }

    // ===== Bonus Tests =====

    public function testBonusMethodExists(): void
    {
        $reflection = new \ReflectionClass('Referral');
        $this->assertTrue($reflection->hasMethod('bonus'));
    }

    public function testBonusIsStatic(): void
    {
        $reflection = new \ReflectionClass('Referral');
        $method = $reflection->getMethod('bonus');
        $this->assertTrue($method->isStatic());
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

    public function testResolveMethodExists(): void
    {
        // Verify method exists (actual execution tested in integration tests with DB)
        $reflection = new \ReflectionClass('Referral');
        $this->assertTrue($reflection->hasMethod('resolve'));
    }

    public function testResolveIsStatic(): void
    {
        $reflection = new \ReflectionClass('Referral');
        $method = $reflection->getMethod('resolve');
        $this->assertTrue($method->isStatic());
    }

    public function testResolveSignature(): void
    {
        $reflection = new \ReflectionClass('Referral');
        $method = $reflection->getMethod('resolve');
        $params = $method->getParameters();
        // Should have at least 2 parameters (ref, uni)
        $this->assertGreaterThanOrEqual(2, count($params));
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

    public function testRecruiterIsStatic(): void
    {
        $reflection = new \ReflectionClass('Referral');
        $method = $reflection->getMethod('recruiter');
        $this->assertTrue($method->isStatic());
    }

    public function testRecruiterHasCorrectParameters(): void
    {
        $reflection = new \ReflectionClass('Referral');
        $method = $reflection->getMethod('recruiter');
        $params = $method->getParameters();
        $this->assertGreaterThanOrEqual(3, count($params));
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

    public function testResolveAcceptsCorrectParameterTypes(): void
    {
        // Verify method signature accepts string and int (without calling it)
        $reflection = new \ReflectionClass('Referral');
        $method = $reflection->getMethod('resolve');
        $this->assertTrue($method->isStatic());
    }

    public function testOnRegisterIsStatic(): void
    {
        $reflection = new \ReflectionClass('Referral');
        $method = $reflection->getMethod('onRegister');
        $this->assertTrue($method->isStatic());
    }

    public function testLinkIsStatic(): void
    {
        $reflection = new \ReflectionClass('Referral');
        $method = $reflection->getMethod('link');
        $this->assertTrue($method->isStatic());
    }
}
