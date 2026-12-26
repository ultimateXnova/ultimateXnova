# 🧪 Testing Guide — Start Here

Willkommen! Dieses Projekt hat jetzt eine komplette Test-Suite. Hier ist der beste Einstiegspunkt je nach deiner Situation.

---

## 🚀 Schnellstart (3 Minuten)

### Option A: Lokal (auf deinem Mac)
```bash
composer test          # Alle Tests
composer test:coverage # Mit Coverage-Report
open build/coverage/index.html
```

**Voraussetzung:** PHP 8.6+ (sollte auf deinem Mac sein)  
**Docs:** [LOCAL_TESTING.md](LOCAL_TESTING.md)

### Option B: Docker (empfohlen für Coverage)
```bash
composer test:coverage
open build/coverage/index.html
```

**Oder manuell:**
```bash
docker-compose build
docker-compose run phpunit-coverage
```

**Voraussetzung:** Docker Desktop installiert  
**Docs:** [DOCKER_QUICK_START.md](DOCKER_QUICK_START.md)

---

## 📚 Dokumentation

| Datei | Für wen | Was |
|-------|--------|-----|
| **[TESTING_CHEATSHEET.md](TESTING_CHEATSHEET.md)** | Alle | Quick-Ref: Befehle, Patterns, Tipps |
| **[TESTING.md](TESTING.md)** | Anfänger | Vollständiges Guide: Setup, Schreiben, Mocking |
| **[LOCAL_TESTING.md](LOCAL_TESTING.md)** | Local DevOps | Ohne Docker testen (schneller) |
| **[DOCKER_QUICK_START.md](DOCKER_QUICK_START.md)** | Docker Anfänger | 5 Befehle, das war's |
| **[DOCKER_TROUBLESHOOTING.md](DOCKER_TROUBLESHOOTING.md)** | Docker Probleme | "No space left" / Hängt / Fehler |

---

## 🎯 Je nach Situation

### "Ich will schnell einen Test laufen lassen"
```bash
composer test:unit
```
→ [TESTING_CHEATSHEET.md](TESTING_CHEATSHEET.md)

### "Docker speicherproblem / 'No space left on device'"
```bash
docker system prune -a --volumes -f
```
→ [DOCKER_TROUBLESHOOTING.md](DOCKER_TROUBLESHOOTING.md)

### "Ich will Coverage-Report mit schönem HTML"
```bash
make coverage-open
```
→ [DOCKER_QUICK_START.md](DOCKER_QUICK_START.md)

### "Wie schreibe ich Tests?"
→ [TESTING.md](TESTING.md) + [TESTING_CHEATSHEET.md](TESTING_CHEATSHEET.md)

### "Ich will lokal ohne Docker testen"
→ [LOCAL_TESTING.md](LOCAL_TESTING.md)

### "Meine Tests sind langsam / Was kann ich optimieren?"
→ [TESTING_CHEATSHEET.md](TESTING_CHEATSHEET.md) — ⚡ Performance Tips

---

## 📊 Aktuelle Status

```
✅ PHPUnit 11 installiert
✅ Xdebug/PCOV (via Docker)
✅ Coverage-Reports (HTML)
✅ 2 Example-Tests (funktionieren)
✅ Composer Scripts konfiguriert
✅ CI/CD (GitHub Actions) vorbereitet
```

**Setup für Tests:** 30% erledigt  
**Nächster Schritt:** Erste echte Tests schreiben (Database, Referral, FleetFunctions)

---

## 🛠️ Werkzeuge

### composer test
```bash
# Was: Alle Tests (Unit + Integration)
# Wie lange: ~5 Sekunden
# Mit Coverage: Ja, mit Xdebug/PCOV
# Braucht: PHP 8.6+
```

### docker-compose run phpunit
```bash
# Was: Tests in Docker Container
# Wie lange: ~10 Sekunden (mit Xdebug/PCOV)
# Mit Coverage: Ja (zuverlässig)
# Braucht: Docker Desktop
```

### make commands
```bash
composer test                    # Alle Tests
composer test:unit              # Nur Unit-Tests
composer test:integration       # Nur Integration
composer test:coverage          # Mit Coverage Report
open build/coverage/index.html   # HTML öffnen
```

---

## 📝 Nächste Schritte

1. **Versuch lokal:** `composer test` (sollte 2 Tests passen)
2. **Falls Docker nötig:** `docker-compose build && docker-compose run phpunit`
3. **Schreib erste Tests** für:
   - Database (critical: select, update, binding)
   - Referral (security: banned users, validation)
   - FleetFunctions (complex: battle logic)
4. **Schau Coverage-Report:** `open build/coverage/index.html`
5. **Ziel:** 70–75% Coverage (nicht 90%+)

---

## 🆘 Häufige Probleme

| Problem | Lösung |
|---------|--------|
| "php: command not found" | `brew install php@8.6` |
| "docker: command not found" | Installiere [Docker Desktop](https://docker.com) |
| Docker "No space left" | [DOCKER_TROUBLESHOOTING.md](DOCKER_TROUBLESHOOTING.md) |
| Tests hängen | Einzelnen Test laufen: `vendor/bin/phpunit tests/Unit/X.php` |
| Coverage funktioniert nicht | Braucht Xdebug/PCOV (via Docker automatisch) |

---

## 📞 Support

- **PHP/PHPUnit Fragen:** [phpunit.de](https://phpunit.de/)
- **Docker Fragen:** [docs.docker.com](https://docs.docker.com/)
- **Lokales Setup:** Siehe [LOCAL_TESTING.md](LOCAL_TESTING.md)
- **Docker Setup:** Siehe [DOCKER_TROUBLESHOOTING.md](DOCKER_TROUBLESHOOTING.md)

---

## ✨ Das war's!

Los geht's:

```bash
# Local (schnell)
composer test

# Oder Docker (zuverlässiger)
docker-compose build && docker-compose run phpunit
```

Happy testing! 🎉
