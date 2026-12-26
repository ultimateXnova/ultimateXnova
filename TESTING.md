# Testing Guide

## 🚀 Quick Start (Local)

```bash
# Run all tests (requires PHP 8.6+)
composer test

# Unit tests only
composer test:unit

# Integration tests only
composer test:integration

# Generate coverage report (requires Xdebug/PCOV)
composer test:coverage
```

## 🐳 Docker (Recommended for Coverage)

### Setup
```bash
# Build the image
docker-compose build

# or with PCOV for faster coverage (recommended)
docker-compose build --no-cache
```

### Run Tests in Docker

```bash
# All tests with coverage
docker-compose run phpunit-coverage

# Unit tests only
docker-compose run phpunit-unit

# Integration tests only
docker-compose run phpunit-integration

# Interactive shell in container
docker-compose run phpunit bash
```

### View Coverage Report

After running `docker-compose run phpunit-coverage`, open in browser:
```bash
open build/coverage/index.html
```

### One-liners

```bash
# Full test run with coverage report
docker-compose down && docker-compose up phpunit-coverage

# Just run tests (no coverage overhead)
docker-compose run phpunit

# Clean build (fresh image)
docker-compose build --no-cache && docker-compose run phpunit
```

## 📊 Coverage Reports

Coverage reports are generated in `build/coverage/`:
- `index.html` — Interactive HTML report
- Shows line, function, class coverage
- Drill down into source files

### Target: 70–75% Coverage

Focus on:
- ✅ Database queries & parameter binding
- ✅ Referral validation & security checks
- ✅ FleetFunctions battle logic
- ✅ Cronjob execution & state

Skip:
- ❌ Templates & UI output
- ❌ Private methods (unless critical)
- ❌ Configuration loading
- ❌ Error logging

## 🧪 Writing Tests

### File Structure
```
tests/
├── Unit/
│   ├── DatabaseTest.php
│   ├── ReferralTest.php
│   └── ...
└── Integration/
    ├── BattleSimulatorTest.php
    └── ...
```

### Basic Test Template
```php
namespace Tests\Unit;

class MyFeatureTest extends TestCase
{
    public function testHappyPath(): void
    {
        // Setup
        $obj = new MyClass();
        
        // Execute
        $result = $obj->doSomething();
        
        // Assert
        $this->assertEquals('expected', $result);
    }

    public function testErrorCase(): void
    {
        $this->expectException(MyException::class);
        new MyClass('invalid');
    }
}
```

### Common Assertions
```php
$this->assertTrue($value);
$this->assertFalse($value);
$this->assertEquals($expected, $actual);
$this->assertNull($value);
$this->assertCount(3, $array);
$this->assertArrayHasKey('key', $array);
$this->assertStringContains('needle', 'haystack');
```

## 🔍 Debugging Tests in Docker

```bash
# Run with verbose output
docker-compose run phpunit --verbose

# Run single test file
docker-compose run phpunit tests/Unit/DatabaseTest.php

# Run tests matching pattern
docker-compose run phpunit --filter testSomething
```

## 📝 Continuous Integration

Add to `.github/workflows/tests.yml`:
```yaml
name: Tests
on: [push, pull_request]

jobs:
  test:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v3
      - uses: docker/build-push-action@v4
        with:
          context: .
          push: false
      - run: docker-compose run phpunit-coverage
```

## ⚡ Performance Tips

- Use PCOV instead of Xdebug for coverage (3–5x faster)
- Run `composer test:unit` during development
- Use `--filter` to run single tests
- Coverage reports are generated in `build/` (gitignored)

## 🛠️ Troubleshooting

### "No code coverage driver available"
→ Xdebug/PCOV not installed. Use Docker.

### Tests run slowly in Docker
→ Check Docker Desktop resource limits (CPU/RAM)

### Docker build fails
→ Run `docker-compose build --no-cache`

### Permission denied on build/
→ Run: `sudo chown -R $(id -u):$(id -g) build/`
