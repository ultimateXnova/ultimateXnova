<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        // Setup test environment here
    }

    protected function tearDown(): void
    {
        parent::tearDown();
        // Cleanup after each test
    }
}
