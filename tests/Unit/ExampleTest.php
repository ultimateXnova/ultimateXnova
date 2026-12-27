<?php

namespace Tests\Unit;

class ExampleTest extends TestCase
{
    public function testExample(): void
    {
        $this->assertTrue(true);
    }

    public function testBasicCalculation(): void
    {
        $result = 1 + 1;
        $this->assertEquals(2, $result);
    }
}
