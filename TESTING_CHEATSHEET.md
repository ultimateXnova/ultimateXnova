# Testing Cheat Sheet

## 🏃 Schnellste Wege zum Testen

### Local (ohne Docker)
```bash
composer test                 # Alle Tests
composer test:unit           # Nur Unit-Tests (schnell)
composer test:coverage       # Mit Coverage-Report
```

### Docker (mit Coverage - EMPFOHLEN)
```bash
composer install              # Einmalig: Dependencies
composer test:coverage        # Tests + Coverage
open build/coverage/index.html # HTML Report öffnen
```

### Single Test
```bash
# Local
composer test -- tests/Unit/DatabaseTest.php

# Docker
docker-compose run phpunit tests/Unit/DatabaseTest.php
```

---

## 📝 Test schreiben in 2 Min

```php
<?php

namespace Tests\Unit;

class MyFeatureTest extends TestCase
{
    public function testHappyPath(): void
    {
        // Setup
        $obj = new MyClass();
        
        // Execute
        $result = $obj->doSomething('input');
        
        // Assert
        $this->assertEquals('expected', $result);
    }

    public function testErrorHandling(): void
    {
        $this->expectException(\RuntimeException::class);
        
        new MyClass('invalid');
    }
}
```

**Speichern als:** `tests/Unit/MyFeatureTest.php`

---

## 🧪 Test-Patterns

### Mocking Dependencies
```php
public function testWithMock(): void
{
    $mock = $this->createMock(Database::class);
    $mock->expects($this->once())
        ->method('select')
        ->willReturn(['id' => 1]);
    
    $service = new MyService($mock);
    $result = $service->findById(1);
    
    $this->assertEquals(1, $result['id']);
}
```

### Asserting Exceptions
```php
$this->expectException(\InvalidArgumentException::class);
$this->expectExceptionMessage('Invalid user');

new UserService('');
```

### Array Assertions
```php
$this->assertCount(2, $array);
$this->assertArrayHasKey('id', $array);
$this->assertArrayNotHasKey('password', $array);
$this->assertContains('value', $array);
```

### String Assertions
```php
$this->assertStringContains('needle', 'haystack');
$this->assertStringStartsWith('prefix', $string);
$this->assertStringEndsWith('suffix', $string);
```

---

## 🎯 Was testen?

### Priorität 1 (Must-Have)
- **Database** — queries, parameter binding, transactions
- **Referral** — validation, security checks (banned users, etc)

### Priorität 2 (Should-Have)
- **FleetFunctions** — battle simulator logic
- **Cronjob** — timing, execution order

### Priorität 3 (Nice-to-Have)
- Error handlers
- Validation logic
- Edge cases

### Skip (zu aufwendig)
- Templates & UI rendering
- Private methods (unless critical)
- Configuration loading
- External API calls (use mocks)

---

## 📊 Coverage ziehen

```bash
# Nach Tests schauen
composer test:coverage

# HTML öffnet sich
# Oder manuell: open build/coverage/index.html

# Green = covered
# Red = not covered
# Orange = partial coverage
```

**Target:** 70–75% (nicht 90%+)

---

## 🚨 Häufige Fehler

### "Call to undefined method..."
→ Du mockst falsch. Check Mock-Setup.

### "No assertions made"
→ Test hat kein `$this->assert*()`. Add: `$this->assertTrue(true);`

### Test läuft nicht
→ Filename muss `*Test.php` sein
→ Namespace muss `Tests\Unit` oder `Tests\Integration` sein

### Docker Build fehlgeschlagen
→ Run: `docker-compose build --no-cache`
→ Check: Docker Desktop hat 4GB+ RAM?

---

## ⚡ Tipps für schnelle Tests

```bash
# Nur Unit-Tests (schneller)
composer test:unit

# Einzelnen Test debuggen
docker-compose run phpunit tests/Unit/X.php --verbose

# Tests im Watch-Mode (braucht separate Tool)
phpunit-watcher watch
```

---

## 🔗 Nützliche Links

- [PHPUnit Docs](https://phpunit.de/documentation.html)
- [Assertions Reference](https://phpunit.de/assertions.html)
- [Mocking](https://phpunit.de/manual/current/en/test-doubles.html)

---

## 📋 Workflow

1. **Schreib einen Test, der fehlschlägt** (Red)
2. **Schreib Code, der den Test besteht** (Green)
3. **Refactor dich sauber weg** (Refactor)
4. **Commit + Push**

```bash
docker-compose run phpunit          # Red
# edit code...
docker-compose run phpunit          # Green
# refactor...
docker-compose run phpunit          # Still Green
git add . && git commit -m "..."
```
