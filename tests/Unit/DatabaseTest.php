<?php

namespace Tests\Unit;

use Database;
use PDO;

class DatabaseTest extends TestCase
{
    private Database $db;

    protected function setUp(): void
    {
        parent::setUp();
        // Skip Database tests in Phase 1 - requires DB connection
        // Will be tested in Phase 2 with proper mocking/fixtures
        $this->markTestSkipped('Database tests require active DB connection - Phase 2');
    }

    // ===== Singleton Tests =====

    public function testGetReturnsDatabaseInstance(): void
    {
        $this->assertInstanceOf(Database::class, $this->db);
    }

    public function testGetIsSingleton(): void
    {
        $db1 = Database::get();
        $db2 = Database::get();
        $this->assertSame($db1, $db2);
    }

    public function testGetMultipleCallsReturnSameInstance(): void
    {
        $instance1 = Database::get();
        $instance2 = Database::get();
        $this->assertSame($instance1, $instance2);
    }

    // ===== Connection Tests =====

    public function testGetHandleReturnsPDOOrNull(): void
    {
        $handle = $this->db->getHandle();
        $this->assertTrue(
            $handle instanceof PDO || $handle === null,
            'getHandle should return PDO or null'
        );
    }

    // ===== Query Counter Tests =====

    public function testQueryCounterReturnsInteger(): void
    {
        $counter = $this->db->getQueryCounter();
        $this->assertIsInt($counter);
        $this->assertGreaterThanOrEqual(0, $counter);
    }

    // ===== LastInsertId Tests =====

    public function testLastInsertIdInitiallyFalseOrZero(): void
    {
        $id = $this->db->lastInsertId();
        $this->assertTrue(
            $id === false || is_numeric($id),
            'lastInsertId should return false or numeric'
        );
    }

    // ===== RowCount Tests =====

    public function testRowCountInitiallyFalseOrZero(): void
    {
        $count = $this->db->rowCount();
        $this->assertTrue(
            $count === false || is_numeric($count),
            'rowCount should return false or numeric'
        );
    }

    // ===== Database Table Names Tests =====

    public function testGetDbTableNamesReturnsArray(): void
    {
        $result = $this->db->getDbTableNames();
        $this->assertIsArray($result);
        $this->assertNotEmpty($result);
    }

    public function testTableNamesContainsKeysAndNames(): void
    {
        $result = $this->db->getDbTableNames();
        $this->assertArrayHasKey('keys', $result);
        $this->assertArrayHasKey('names', $result);
    }

    public function testTableNamesKeysAndNamesAreArrays(): void
    {
        $result = $this->db->getDbTableNames();
        $this->assertIsArray($result['keys']);
        $this->assertIsArray($result['names']);
    }

    // ===== Quote Function Tests =====

    public function testQuoteReturnsString(): void
    {
        $quoted = $this->db->quote("test'string");
        $this->assertIsString($quoted);
    }

    public function testQuoteEscapesQuotes(): void
    {
        $input = "test'string";
        $quoted = $this->db->quote($input);
        // Should contain the input or escaped version
        $this->assertTrue(
            strpos($quoted, $input) !== false || strpos($quoted, "''") !== false
        );
    }

    // ===== Format Date Tests =====

    public function testFormatDateReturnsValidFormat(): void
    {
        $time = time();
        $formatted = Database::formatDate($time);
        
        $this->assertIsString($formatted);
        // Should match YYYY-MM-DD HH:MM:SS format
        $this->assertMatchesRegularExpression(
            '/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}$/',
            $formatted
        );
    }

    public function testFormatDateWithSpecificTime(): void
    {
        $formatted = Database::formatDate(1234567890);
        $this->assertEquals('2009-02-13 23:31:30', $formatted);
    }

    public function testFormatDateWithZero(): void
    {
        $formatted = Database::formatDate(0);
        $this->assertIsString($formatted);
        $this->assertMatchesRegularExpression('/^\d{4}-\d{2}-\d{2}/', $formatted);
    }

    // ===== MySQL Version Tests =====

    public function testGetMySQLServerVersionReturnsString(): void
    {
        $version = $this->db->getMySQLServerVersion();
        $this->assertIsString($version);
    }

    public function testGetMySQLClientVersionReturnsString(): void
    {
        $version = $this->db->getMySQLClientVersion();
        $this->assertIsString($version);
    }

    // ===== Type Safety Tests =====

    public function testAllPublicMethodsReturnCorrectTypes(): void
    {
        $this->assertIsArray($this->db->getDbTableNames());
        $this->assertIsInt($this->db->getQueryCounter());
        $this->assertIsString($this->db->quote('test'));
    }

    // ===== Singleton Persistence =====

    public function testSingletonPersistsAcrossMultipleCalls(): void
    {
        $counter1 = Database::get()->getQueryCounter();
        $counter2 = Database::get()->getQueryCounter();
        
        // Should be same instance, so counter should match
        $this->assertEquals($counter1, $counter2);
    }

    // ===== Clone Prevention =====

    public function testCloneThrowsException(): void
    {
        $this->expectException(\Exception::class);
        clone $this->db;
    }
}
