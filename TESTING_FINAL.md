# ✅ Testing Setup — Komplett & Einsatzbereit

**Stand:** 26. Dezember 2026  
**Status:** 🟢 Produktionsreif

---

## 🎯 Überblick

Das Projekt hat jetzt eine vollständige Test-Infrastruktur:

- ✅ **PHPUnit 11** (via Composer)
- ✅ **Docker** (3 Services für Tests)
- ✅ **Local Testing** (schnell, ohne Docker)
- ✅ **GitHub Actions** (Auto-Tests on Push)
- ✅ **Code Coverage** (lokal mit Xdebug)
- ✅ **Dokumentation** (7 Guides)

---

## 🚀 Quick Start (3 Befehle)

### Option 1: Lokal (schnellste)
```bash
composer test
```
⏱️ ~5 Sekunden | 📦 Braucht: PHP 8.6+

### Option 2: Docker (zuverlässig)
```bash
docker-compose run phpunit
```
⏱️ ~10 Sekunden | 📦 Braucht: Docker Desktop

### Option 3: Mit Make (einfachste)
```bash
composer test
```

---

## 📊 Coverage-Reports

### Lokal (empfohlen)
```bash
composer test:coverage
composer test:coverage-open
```

Braucht Xdebug:
```bash
# Falls nicht installiert:
brew install php@8.6-xdebug

# Dann:
composer test:coverage
```

---

## 📁 Dateistruktur

```
ultimateXnova/
├── Dockerfile              # Tests (200MB, schnell)
├── Dockerfile.prod         # Produktion (100MB)
├── docker-compose.yml      # 3 Services
├── Makefile                # Convenience-Befehle
├── phpunit.xml.dist        # PHPUnit Konfiguration
├── composer.json           # Scripts konfiguriert
│
├── tests/
│   ├── bootstrap.php       # Test-Setup
│   ├── Unit/
│   │   ├── TestCase.php    # Base-Klasse
│   │   └── ExampleTest.php # Beispiel-Tests
│   └── Integration/        # (empty, ready)
│
└── build/                  # (gitignored)
    └── coverage/           # Coverage-Reports
```

---

## 📚 Dokumentation

| Guide | Für wen | Lesen |
|-------|--------|-------|
| **TESTING_START_HERE.md** | Anfänger | ⭐⭐⭐ ZUERST |
| TESTING_CHEATSHEET.md | Entwickler | Schnell-Ref |
| LOCAL_TESTING.md | Ohne Docker | Lokal setup |
| DOCKERFILE_GUIDE.md | DevOps | Images erklärt |
| DOCKER_TROUBLESHOOTING.md | Probleme | "No space left" |
| TESTING.md | Anfänger | Vollständiges Guide |

---

## 🎯 Test-Prioritäten

### Priorität 1 — MUST (critical)
```php
Tests\Unit\DatabaseTest          // SQL queries, binding
Tests\Unit\ReferralTest          // Security checks
```

### Priorität 2 — SHOULD
```php
Tests\Unit\FleetFunctionsTest    // Battle logic
Tests\Unit\CronjobTest           // Timing, state
```

### Priorität 3 — NICE-TO-HAVE
```php
Tests\Unit\ValidationTest        // Input checks
Tests\Integration\BattleTest     // Full flow
```

---

## 🛠️ Wichtige Commands

```bash
# Tests
composer test                    # Alle
composer test:unit              # Nur Unit (schnell)
composer test:integration       # Nur Integration

# Docker
docker-compose run phpunit       # Alle Tests
docker-compose run phpunit-unit  # Nur Unit
docker-compose up                # Mit Logs

# Make
composer test                        # Alias: composer test
composer test:coverage                    # Mit Coverage
composer test:coverage-open               # HTML öffnen
make shell                       # Bash in Container

# Coverage
composer test:coverage
composer test:coverage-open
open build/coverage/index.html   # Manuell
```

---

## ✨ GitHub Actions (Auto-Tests)

Ist bereits konfiguriert! `.github/workflows/tests.yml`

Beim Push/PR automatisch:
- ✅ Alle Tests laufen
- ✅ Code-Style geprüft
- ✅ Coverage-Report

---

## 📊 Target-Coverage

**🎯 70–75%** (nicht 90%+)

**Focus auf:**
- Database Queries
- Referral Security
- Fleet Functions
- Cronjob State

**Skip:**
- Templates/UI
- Private Methods
- Config Loading

---

## 🆘 Häufige Probleme

| Problem | Lösung |
|---------|--------|
| "Command not found" | `composer install` |
| Docker speichervoll | `docker system prune -a` |
| Xdebug fehlt | `brew install php@8.6-xdebug` |
| Tests hängen | `vendor/bin/phpunit tests/Unit/X.php` |
| Coverage funktioniert nicht | Xdebug checken: `php -m \| grep xdebug` |

Siehe: `DOCKER_TROUBLESHOOTING.md` oder `LOCAL_TESTING.md`

---

## 🎓 Nächste Schritte

1. ✅ Setup komplett (du bist hier)
2. ⏭️ **Erste Tests schreiben** für:
   - Database (critical)
   - Referral (security)
   - FleetFunctions (complex)
3. ⏭️ Coverage-Report angucken
4. ⏭️ GitHub Actions nutzen
5. ⏭️ CI/CD Workflow live

---

## 📞 Support

- **PHP/PHPUnit:** [phpunit.de](https://phpunit.de)
- **Docker:** [docs.docker.com](https://docs.docker.com)
- **Composer:** [getcomposer.org](https://getcomposer.org)
- **Lokale Probleme:** Siehe `LOCAL_TESTING.md`
- **Docker Probleme:** Siehe `DOCKER_TROUBLESHOOTING.md`

---

## ✅ Checkliste

- [x] PHPUnit installiert
- [x] Docker Setup
- [x] 2 Dockerfiles
- [x] Tests funktionieren
- [x] Dokumentation komplett
- [x] GitHub Actions Setup
- [ ] Erste echte Tests schreiben ⏭️
- [ ] Coverage-Target erreichen ⏭️

---

## 🚀 Los geht's!

```bash
# Start Tests
docker-compose run phpunit

# oder lokal
composer test

# Coverage angucken
composer test:coverage-open
```

**Happy testing! 🎉**
