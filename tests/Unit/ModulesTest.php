<?php

namespace Tests\Unit;

use Modules;

class ModulesTest extends TestCase
{
    // ===== Hook System Tests =====

    public function testOnMethodExists(): void
    {
        $reflection = new \ReflectionClass('Modules');
        $this->assertTrue($reflection->hasMethod('on'));
    }
    
    public function testFireMethodExists(): void
    {
        $reflection = new \ReflectionClass('Modules');
        $this->assertTrue($reflection->hasMethod('fire'));
    }

    public function testFilterMethodExists(): void
    {
        $reflection = new \ReflectionClass('Modules');
        $this->assertTrue($reflection->hasMethod('filter'));
    }

    public function testHtmlMethodExists(): void
    {
        $reflection = new \ReflectionClass('Modules');
        $this->assertTrue($reflection->hasMethod('html'));
    }

    // ===== Public Methods Inventory =====

    public function testModulesHasPublicMethods(): void
    {
        $reflection = new \ReflectionClass('Modules');
        $methods = $reflection->getMethods(\ReflectionMethod::IS_PUBLIC);
        
        // Should have several public methods
        $this->assertGreaterThan(3, count($methods));
    }

    // ===== Modules Architecture Tests =====

    public function testModulesIsStatic(): void
    {
        $reflection = new \ReflectionClass('Modules');
        $methods = $reflection->getMethods(\ReflectionMethod::IS_STATIC);
        
        // Core methods should be static
        $this->assertGreaterThan(0, count($methods));
    }
}
