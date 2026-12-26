# Local Testing (ohne Docker)

Wenn Docker Speicherprobleme hat oder nicht läuft, kannst du auch lokal auf deinem Mac testen.

## ✅ Voraussetzungen

```bash
# Check PHP version (need 8.6+)
php --version

# Check wenn Xdebug/PCOV installed
php -m | grep -E "xdebug|pcov"
```

Falls nicht installed:

```bash
# macOS (via Homebrew)
brew install php@8.6
brew install php@8.6-xdebug

# Dann link it
brew link php@8.6
php --version  # Should show 8.6
```

---

## 🚀 Tests lokal laufen

```bash
# Alle Tests (schnell, keine Coverage)
composer test

# Unit-Tests (noch schneller)
composer test:unit

# Mit Coverage Report (braucht Xdebug)
composer test:coverage
```

## 📊 Coverage-Report ansehen

```bash
# Nach composer test:coverage
open build/coverage/index.html
```

---

## 🧪 Single Test laufen

```bash
# Spezific Test-Datei
vendor/bin/phpunit tests/Unit/DatabaseTest.php

# Mit Verbose
vendor/bin/phpunit tests/Unit/DatabaseTest.php --verbose

# Tests matching pattern
vendor/bin/phpunit --filter testHappyPath
```

---

## 🆘 Wenn Xdebug/PCOV nicht installiert

Coverage funktioniert nicht ohne. Lösungen:

### Option 1: PECL installieren
```bash
pecl install xdebug
# Oder
pecl install pcov
```

### Option 2: Homebrew
```bash
brew install php@8.6-xdebug
brew link php@8.6-xdebug
```

### Option 3: Docker trotzdem nutzen (auch mit Speicherproblemen)
```bash
# Clean & Fresh
docker system prune -a --volumes -f
# Dann versuchen ohne --no-cache
docker-compose build
```

---

## 📝 composer.json Scripts

Die Test-Scripts sind bereits in `composer.json` konfiguriert:

```json
{
  "scripts": {
    "test": "phpunit",
    "test:coverage": "phpunit --coverage-html build/coverage",
    "test:unit": "phpunit --testsuite Unit",
    "test:integration": "phpunit --testsuite Integration"
  }
}
```

Also einfach:
```bash
composer test
composer test:unit
composer test:coverage
```

---

## ⚡ Performance-Tipps

```bash
# Nur Unit-Tests (schneller)
composer test:unit

# Spezific Test-Datei (am schnellsten)
vendor/bin/phpunit tests/Unit/MyTest.php

# Stop on first failure
vendor/bin/phpunit --stop-on-failure

# Stop on error
vendor/bin/phpunit --stop-on-error
```

---

## 🔄 Workflow

```bash
# 1. Entwickle Feature/Bugfix
# 2. Schreib Test
$ composer test:unit

# 3. Code ändern bis Test grün
$ composer test:unit

# 4. Alle Tests check
$ composer test

# 5. Coverage report
$ composer test:coverage
$ open build/coverage/index.html

# 6. Commit & Push
$ git add . && git commit -m "..."
```

---

## 🆚 Docker vs. Local

| | Docker | Local |
|---|---|---|
| **Setup** | 5-10 Min | Sofort |
| **Speed** | Langsamer (Overhead) | Schnell |
| **Coverage** | ✅ Zuverlässig | ✅ Wenn Xdebug installed |
| **Environment** | Isoliert | Dein System |
| **CI/CD** | Besser | - |

**Empfehlung:**
- **Entwicklung:** Local (schneller)
- **Deployment / CI:** Docker (reproduzierbar)

---

## 📋 Troubleshooting

### "PHPUnit not found"
```bash
vendor/bin/phpunit --version
# Falls nicht: composer install
```

### "Cannot find Xdebug"
```php
# Tests laufen immer noch, nur Coverage geht nicht
# Entweder: Xdebug installieren (siehe oben)
# Oder: Nur composer test nutzen (ohne coverage)
```

### "Tests fail: Class not found"
```bash
# Autoloader regenerieren
composer dump-autoload
```

---

## 📚 Weitere Ressourcen

- [PHPUnit Docs](https://phpunit.de/)
- [Composer Docs](https://getcomposer.org/)
- [PHP 8.6 Docs](https://www.php.net/manual/en/)
