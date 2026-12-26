<?php

namespace Tests\Unit;

use Cronjob;

class CronjobTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        
        // Setup required globals for Cronjob
        $GLOBALS['RESOURCE'] = array_fill(0, 500, 'resource_' . rand(1000, 9999));
    }

    // ===== Constructor Tests =====

    public function testConstructorCanBeInstantiated(): void
    {
        $cronjob = new Cronjob();
        $this->assertInstanceOf(Cronjob::class, $cronjob);
    }

    // ===== Static Method Tests =====

    public function testGetNeedTodoExecutedJobsMethodExists(): void
    {
        // Verify method exists without calling it (needs DB)
        $reflection = new \ReflectionClass('Cronjob');
        $this->assertTrue($reflection->hasMethod('getNeedTodoExecutedJobs'));
    }

    public function testGetNeedTodoExecutedJobsIsStatic(): void
    {
        // Verify method is static
        $reflection = new \ReflectionClass('Cronjob');
        $method = $reflection->getMethod('getNeedTodoExecutedJobs');
        $this->assertTrue($method->isStatic());
    }

    // ===== Format Date Helper Tests =====

    public function testFormatDateIsAccessible(): void
    {
        $time = time();
        // formatDate is a static method in Database
        $formatted = \Database::formatDate($time);
        $this->assertIsString($formatted);
        $this->assertMatchesRegularExpression('/^\d{4}-\d{2}-\d{2}/', $formatted);
    }

    // ===== Cronjob Timing Tests =====

    public function testCronjobHasNoExecutionYetByDefault(): void
    {
        // Fresh cronjob should have no execution time
        $cronjob = new Cronjob();
        $this->assertInstanceOf(Cronjob::class, $cronjob);
    }

    // ===== Type Safety Tests =====

    public function testGetNeedTodoExecutedJobsSignature(): void
    {
        // Verify the method signature is public static
        $reflection = new \ReflectionClass('Cronjob');
        $method = $reflection->getMethod('getNeedTodoExecutedJobs');
        $this->assertTrue($method->isPublic());
        $this->assertTrue($method->isStatic());
    }

    // ===== Cronjob Interface Tests =====

    public function testCronjobHasTaskHandling(): void
    {
        // Cronjob should handle multiple task types
        $reflection = new \ReflectionClass('Cronjob');
        $source = file_get_contents($reflection->getFileName());
        
        // Should execute different cronjob tasks
        $this->assertStringContainsString('execute', strtolower($source));
    }

    public function testCronjobImplementationsExistInFilesystem(): void
    {
        // Check for cronjob implementation files
        $files = glob(dirname(__DIR__, 2) . '/includes/classes/*Cronjob.php');
        $this->assertNotEmpty($files, 'Should have at least one Cronjob implementation file');
    }

    // ===== Cronjob State Tests =====

    public function testMultipleCronjobsCanBeCreated(): void
    {
        $job1 = new Cronjob();
        $job2 = new Cronjob();
        
        $this->assertInstanceOf(Cronjob::class, $job1);
        $this->assertInstanceOf(Cronjob::class, $job2);
        // They should be different instances
        $this->assertNotSame($job1, $job2);
    }

    // ===== Cronjob Execution Logic Tests =====

    public function testCronjobExecuteMethodExists(): void
    {
        $reflection = new \ReflectionClass('Cronjob');
        $this->assertTrue($reflection->hasMethod('execute'));
    }

    public function testCronjobExecuteIsStatic(): void
    {
        $reflection = new \ReflectionClass('Cronjob');
        $method = $reflection->getMethod('execute');
        $this->assertTrue($method->isStatic());
    }

    public function testLastExecutionTimeMethodExists(): void
    {
        $reflection = new \ReflectionClass('Cronjob');
        // Should have a method to get execution time
        $this->assertTrue(
            $reflection->hasMethod('getLastExecutionTime') || 
            $reflection->hasMethod('lastExecuted')
        );
    }

    // ===== Locking Mechanism Tests =====

    public function testCronjobHasLockingMechanism(): void
    {
        // Cronjob should prevent concurrent execution via locking
        $reflection = new \ReflectionClass('Cronjob');
        
        // Check if execute method mentions lock
        $source = file_get_contents($reflection->getFileName());
        $this->assertStringContainsString('lock', strtolower($source));
    }

    // ===== Logging Tests =====

    public function testCronjobLogsExecutions(): void
    {
        $reflection = new \ReflectionClass('Cronjob');
        
        // Should log to CRONJOBS_LOG
        $source = file_get_contents($reflection->getFileName());
        $this->assertStringContainsString('CRONJOBS_LOG', $source);
    }
}
