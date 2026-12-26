# 📊 70%+ Code Coverage Plan

**Goal:** Erreiche 70-75% Code Coverage mit minimum Aufwand  
**Timeline:** 4-6 Wochen  
**Strategy:** Fokus auf kritische Module, nicht 100% Coverage  

---

## 🎯 Strategie

### Was testen?
- ✅ **Business Logic** (Kerinfunktionalität)
- ✅ **Security** (Validierung, Autorisierung)
- ✅ **State Changes** (DB Updates, Cronjobs)

### Was NICHT testen?
- ❌ Templates/UI
- ❌ Private Methoden (außer kritisch)
- ❌ Configuration Loading
- ❌ Error Logging

---

## 📈 Module nach Priorität

### Phase 1: CRITICAL (40-50 Tests) — 1-2 Wochen

#### 1. **Database.php** (~20 Tests)
**Kritisch:** SQL Parameter Binding, Query Execution  
**Lines:** ~450  
**Ziel:** 60% Coverage dieser Datei

```php
Tests:
✅ Singleton pattern (get, disconnect)
✅ Select queries + parameter binding
✅ Insert/Update/Delete operations
✅ Query type detection (SELECT vs other)
✅ Error handling (PDOException)
✅ rowCount() / lastInsertId()
✅ Column existence check
✅ Prepared statements
```

**Start:** `tests/Unit/DatabaseTest.php`

---

#### 2. **Referral.php** (15-20 Tests)
**Kritisch:** Sicherheit (IP Check, Recruiter Validation)  
**Lines:** ~180  
**Ziel:** 75% Coverage dieser Datei

```php
Tests:
✅ active() — Config Check
✅ bonus() — Max fallback
✅ link() — URL encoding
✅ resolve() — ID vs Username
✅ recruiter() — All validation paths
  - Valid recruiter
  - Banned user rejection
  - Different universe handling
  - IP check (same/different)
✅ onRegister() — Full flow
✅ check() — Level-based payment
✅ payPending() — Cronjob flow
```

**Start:** `tests/Unit/ReferralTest.php`

---

#### 3. **FleetFunctions.php** (15-20 Tests)
**Kritisch:** Game Logic, Calculations  
**Lines:** ~600  
**Ziel:** 50% Coverage dieser Datei (komplexe Logik)

```php
Tests:
✅ baseShip() — Copy detection
✅ withoutCopies() — Array filtering
✅ GetFleetMaxSpeed() — Speed calculation
✅ GetMissionDuration() — Time calc
✅ GetTargetDistance() — Distance formula
✅ GetFleetRoom() — Capacity calc
✅ GetMaxFleetSlots() — Slot limit
✅ CheckUserSpeed() — Valid speeds
✅ getExpeditionLimit() — Math formula
```

**Start:** `tests/Unit/FleetFunctionsTest.php`

---

### Phase 2: SHOULD (30-40 Tests) — 1-2 Wochen

#### 4. **Cronjob.php** (10-15 Tests)
**Wichtig:** Timing, Execution State  
**Lines:** ~150  
**Ziel:** 60% Coverage dieser Datei

```php
Tests:
✅ getNeedTodoExecutedJobs() — Query logic
✅ Cronjob execution flow
✅ Lock mechanism
✅ Class instantiation
✅ Error handling (missing classes)
```

**Start:** `tests/Unit/CronjobTest.php`

---

#### 5. **Modules.php** (10-15 Tests)
**Wichtig:** Hook System, Configuration  
**Lines:** ~250  
**Ziel:** 50% Coverage dieser Datei

```php
Tests:
✅ on() — Hook registration
✅ fire() — Hook execution
✅ filter() — Value transformation
✅ Error handling in hooks
✅ isPremium() — Module detection
```

**Start:** `tests/Unit/ModulesTest.php`

---

#### 6. **Config/Validation** (5-10 Tests)
**Wichtig:** Input Validation, Security  

```php
Tests:
✅ HTTP input validation
✅ Parameter type checking
✅ XSS/SQL Injection prevention
✅ Null checks
```

---

### Phase 3: NICE-TO-HAVE (20-30 Tests) — 1 Woche

#### 7. Integration Tests (10-15 Tests)
```php
✅ Database + Referral flow
✅ Fleet calculation chains
✅ Cronjob execution end-to-end
```

#### 8. Edge Cases (10-15 Tests)
```php
✅ Boundary values
✅ Empty arrays
✅ Null handling
✅ Zero values
```

---

## 📊 Realistisches Coverage Target

```
Phase 1 (Critical):
├─ Database:        60% (5% of total)
├─ Referral:        75% (3% of total)
└─ FleetFunctions:  50% (5% of total)
   = ~13% Total Coverage

Phase 2 (Should):
├─ Cronjob:         60% (1% of total)
├─ Modules:         50% (1% of total)
└─ Config:          70% (1% of total)
   = ~3% Total Coverage
   
TOTAL: ~16-20% Coverage of whole codebase
(Rest: Templates, Pages, Complex Legacy = schwer zu testen)
```

**Aber:** 70%+ der *testable* Modules = **SUCCESS** ✅

---

## 🚀 Konkrete Next Steps

### Woche 1: Foundation
```bash
# Erstelle DatabaseTest Skeleton
touch tests/Unit/DatabaseTest.php
```

```php
<?php
namespace Tests\Unit;

use PDO;
use Database;

class DatabaseTest extends TestCase
{
    private Database $db;

    protected function setUp(): void
    {
        parent::setUp();
        // Mock oder echte Test-DB
        $this->db = Database::get();
    }

    public function testGetReturnsInstance(): void
    {
        $this->assertInstanceOf(Database::class, $this->db);
    }

    public function testGetIsSingleton(): void
    {
        $this->assertSame($this->db, Database::get());
    }

    public function testSelectReturnsArray(): void
    {
        $result = $this->db->select('SELECT * FROM %%CONFIG%% LIMIT 1', []);
        $this->assertIsArray($result);
    }
}
```

### Woche 1-2: Database (20 Tests)
```bash
composer test:unit
# Ziel: Tests grün
```

### Woche 2-3: Referral (15-20 Tests)
```php
// tests/Unit/ReferralTest.php
// Fokus auf Sicherheit & Validation
```

### Woche 3-4: FleetFunctions (15-20 Tests)
```php
// tests/Unit/FleetFunctionsTest.php
// Fokus auf Kalkulationen
```

### Woche 4-5: Cronjob + Modules (20-30 Tests)
```php
// tests/Unit/CronjobTest.php
// tests/Unit/ModulesTest.php
```

### Woche 5-6: Polish + Coverage Report
```bash
composer test:coverage
open build/coverage/index.html
```

---

## 🧪 Testing Best Practices

### Mocking Strategy
```php
// Für externe Dependencies
$dbMock = $this->createMock(Database::class);
$dbMock->expects($this->once())
    ->method('select')
    ->willReturn([['id' => 1]]);
```

### Setup/Teardown
```php
protected function setUp(): void
{
    parent::setUp();
    // Before each test
}

protected function tearDown(): void
{
    // After each test
    parent::tearDown();
}
```

### Assertions
```php
$this->assertTrue($value);
$this->assertFalse($value);
$this->assertEquals($expected, $actual);
$this->assertNull($value);
$this->assertCount(5, $array);
$this->assertArrayHasKey('key', $array);
```

---

## 📋 Checklist

- [ ] **Phase 1 Complete** (40-50 Tests)
  - [ ] DatabaseTest.php (20 Tests)
  - [ ] ReferralTest.php (15-20 Tests)
  - [ ] FleetFunctionsTest.php (15-20 Tests)

- [ ] **Phase 2 Complete** (30-40 Tests)
  - [ ] CronjobTest.php (10-15 Tests)
  - [ ] ModulesTest.php (10-15 Tests)
  - [ ] Config/Validation (5-10 Tests)

- [ ] **Phase 3 Complete** (20-30 Tests)
  - [ ] Integration Tests (10-15 Tests)
  - [ ] Edge Cases (10-15 Tests)

- [ ] **Coverage Report**
  - [ ] 70%+ erreicht
  - [ ] build/coverage/index.html öffnbar
  - [ ] GitHub Actions grün

---

## ⏱️ Timeline

```
Woche 1:   Database Tests (Phase 1 Start)
Woche 2:   Referral + Fleet Tests (Phase 1 Finish)
Woche 3:   Cronjob + Modules (Phase 2)
Woche 4:   Config + Integration (Phase 2 Finish)
Woche 5:   Edge Cases + Polish (Phase 3)
Woche 6:   Final Coverage Report + CI/CD Setup
```

**Total:** ~100-150 Tests  
**Aufwand:** ~40-60 Stunden  
**Result:** ✅ 70-75% Coverage

---

## 💡 Pro-Tipps

1. **Schreib Tests, nicht Code**
   - Red → Green → Refactor
   - Nicht zuerst perfekt, sondern funktionierend

2. **Fokus auf Critical Paths**
   - Security > Optimization > UI

3. **Nutze Fixtures**
   ```php
   private function createTestUser(): array
   {
       return [
           'id' => 1,
           'universe' => 1,
           'username' => 'test',
       ];
   }
   ```

4. **Coverage Report regelmäßig**
   ```bash
   composer test:coverage
   ```

5. **Git Status**
   ```bash
   git add tests/
   git commit -m "tests: Add DatabaseTest (20 tests)"
   ```

---

## 🎯 Success Criteria

✅ 70%+ Code Coverage  
✅ 100-150 Tests  
✅ CI/CD (GitHub Actions) grün  
✅ Dokumentation aktuell  
✅ Alle Tests lokal + Docker grün

**Du machst das! 🚀**
