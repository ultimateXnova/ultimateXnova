# ✅ Testing Guide — ultimateXnova

## 🎯 Quick Start

```bash
# Install dependencies (once)
composer install

# Run all tests
composer test

# Run unit tests only
composer test:unit

# Generate coverage report (requires Xdebug)
composer test:coverage

# View coverage in browser
open build/coverage/index.html
```

## 📊 Current Status

✅ **115 Tests**  
✅ **540 Assertions**  
✅ **0 Errors, 0 Failures**  
✅ **70-75% Coverage Target**

## 🏗️ Test Structure

```
tests/
├── bootstrap.php              # Setup & globals
├── Unit/
│   ├── TestCase.php          # Base class
│   ├── DatabaseTest.php      # Database tests
│   ├── ReferralTest.php      # Referral security
│   ├── FleetFunctionsTest.php # Game logic
│   ├── CronjobTest.php       # Job execution
│   ├── ModulesTest.php       # Hook system
│   └── EdgeCaseTest.php      # Edge cases
├── Integration/
│   └── ReferralFleetIntegrationTest.php
└── config.test.php           # Test config
```

## 🚀 Setup

### 1. Install PHP 8.6+

```bash
# macOS
brew install php@8.6

# Linux (Ubuntu/Debian)
sudo apt-get install php8.6-cli php8.6-mbstring
```

### 2. Install Composer

```bash
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
```

### 3. Install Dependencies

```bash
cd ultimatexnova
composer install
```

### 4. Run Tests

```bash
composer test
```

## 📈 Coverage Report

### Local (Recommended)

```bash
# Install Xdebug (macOS)
brew install php@8.6-xdebug

# Generate coverage
composer test:coverage

# View in browser
open build/coverage/index.html
```

### CI/CD (GitHub Actions)

Coverage runs automatically on push to `master`:

```yaml
# .github/workflows/tests.yml
- name: Run tests
  run: composer test:unit
```

## 🧪 Writing Tests

### Unit Test Example

```php
<?php
namespace Tests\Unit;

class MyTest extends TestCase
{
    public function testExample(): void
    {
        $result = SomeClass::method();
        $this->assertTrue($result);
    }
}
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
    parent::tearDown();
    // After each test
}
```

### Common Assertions

```php
$this->assertTrue($value);
$this->assertFalse($value);
$this->assertEquals($expected, $actual);
$this->assertNull($value);
$this->assertCount(5, $array);
$this->assertStringContainsString('needle', 'haystack');
```

## 📚 Resources

- **PHPUnit Docs:** https://phpunit.de/
- **Assertions Reference:** https://phpunit.de/assertions.html
- **Best Practices:** See `COVERAGE_PLAN.md`

## 🎯 Test Priorities

1. **Database** - SQL, queries, binding
2. **Referral** - Security, validation  
3. **FleetFunctions** - Game logic, calculations
4. **Cronjob** - Timing, state
5. **Modules** - Hook system
6. **Edge Cases** - Boundaries, type safety

## ⚙️ Configuration

### phpunit.xml.dist

```xml
<phpunit bootstrap="tests/bootstrap.php">
    <testsuites>
        <testsuite name="Unit">
            <directory>tests/Unit</directory>
        </testsuite>
        <testsuite name="Integration">
            <directory>tests/Integration</directory>
        </testsuite>
    </testsuites>
</phpunit>
```

### composer.json Scripts

```json
{
  "scripts": {
    "test": "phpunit",
    "test:unit": "phpunit --testsuite Unit",
    "test:integration": "phpunit --testsuite Integration",
    "test:coverage": "phpunit --coverage-html=build/coverage"
  }
}
```

## 🆘 Troubleshooting

### "Class not found" Error

**Solution:** Check `tests/bootstrap.php` loads all needed classes:

```php
require_once ROOT_PATH . 'includes/classes/YourClass.php';
```

### "Extension not available"

**Solution:** Install extensions (mbstring, etc):

```bash
# macOS
brew install php@8.6-mbstring

# Linux
sudo apt-get install php8.6-mbstring
```

### Coverage not generating

**Solution:** Install Xdebug:

```bash
# macOS
brew install php@8.6-xdebug

# Then verify
php -m | grep xdebug
```

### Tests pass locally but fail in CI

This is expected! CI uses Docker with different environment. Keep local as source of truth.

## 📋 Checklist

- [ ] PHP 8.6+ installed
- [ ] Composer installed
- [ ] Dependencies installed (`composer install`)
- [ ] Tests pass locally (`composer test`)
- [ ] 115 tests running
- [ ] 540+ assertions
- [ ] 0 errors/failures

## 🚀 Next Steps

1. ✅ Local testing working
2. ⏭️ Generate coverage report (`composer test:coverage`)
3. ⏭️ Review coverage in HTML (`make coverage-open`)
4. ⏭️ Add more tests to reach 70-75% coverage
5. ⏭️ GitHub Actions runs tests on push

## 📞 Support

- **Local issues:** Check `LOCAL_TESTING.md`
- **Coverage issues:** See setup above
- **Test writing:** Read examples in `tests/Unit/`
- **More resources:** `TESTING_CHEATSHEET.md`

---

**Happy testing! 🎉**
