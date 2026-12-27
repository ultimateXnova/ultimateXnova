# Test Suite für ultimateXnova

## Quick Start

```bash
# Alle Tests laufen
composer test

# Nur Unit-Tests
composer test:unit

# Nur Integration-Tests  
composer test:integration

# Mit Code-Coverage-Report
composer test:coverage
```

## Struktur

```
tests/
├── Unit/              # Unit-Tests (schnell, isoliert)
│   ├── TestCase.php   # Base-Klasse für alle Unit-Tests
│   └── ExampleTest.php
├── Integration/       # Integration-Tests (langsam, mit DB/HTTP)
└── bootstrap.php      # Test-Setup & Autoloader
```

## Test schreiben

### Unit-Test
```php
namespace Tests\Unit;

class MyTest extends TestCase
{
    public function testSomething(): void
    {
        $result = /* your code */;
        $this->assertEquals(expected, $result);
    }
}
```

### Priorität: Was testen?

1. **Database** (kritisch) — select, update, parameter binding
2. **Referral** (Sicherheit) — validation, banned check, edge cases
3. **FleetFunctions** (Complex logic) — sendFleetTest, battle logic
4. **Cronjob** (State) — timing, execution order

## Mocking & Fixtures

```php
// Mock a dependency
$mock = $this->createMock(Database::class);
$mock->expects($this->once())
    ->method('select')
    ->willReturn([...]);
```

## Coverage-Ziel

🎯 **70–75%** (nicht 90%+):
- Core modules testieren
- Legacies mit Mocks umgehen
- UI + Templates ignorieren
