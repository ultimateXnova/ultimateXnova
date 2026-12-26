# Dockerfile Guide

Dieses Projekt hat 2 spezialisierte Dockerfiles je nach Verwendungszweck:

**Hinweis:** Code Coverage wird lokal mit Xdebug gemacht (einfacher und zuverlässiger).

## 🧪 Dockerfile (Tests)

**Für:** Schnelle Tests ohne Code-Coverage  
**Größe:** ~200MB  
**Build-Zeit:** ~30 Sekunden  
**Speicher:** 300MB

```bash
docker build -t ultimaxnova-tests -f Dockerfile .
docker run ultimaxnova-tests
```

**Enthält:**
- PHP 8.6-cli
- Composer
- Projekt-Dependencies
- Keine Test-Tools

**Gut für:**
- Schnelle Tests während Entwicklung
- CI/CD Pipelines
- Regelmäßige Test-Runs

---

## 📊 Coverage-Reports (Lokal mit Xdebug)

**Für:** Code-Coverage Reports  
**Ort:** Lokal auf deinem Mac  
**Speicher:** Minimal  

```bash
# Braucht: PHP 8.6+ mit Xdebug
php -m | grep xdebug

# Dann:
composer test:coverage
open build/coverage/index.html
```

**Enthält:**
- PHP 8.6-cli (dein System)
- Xdebug (für Coverage)
- Composer

**Gut für:**
- Coverage-Reports generieren
- Detaillierte Test-Analyse
- Qualitäts-Metriken

**Falls Xdebug nicht installiert:**
```bash
brew install php@8.6-xdebug
```

Siehe: [LOCAL_TESTING.md](LOCAL_TESTING.md)

---

## 🚀 Dockerfile.prod (Produktion)

**Für:** Deployment in Production  
**Größe:** ~100MB  
**Build-Zeit:** ~15 Sekunden  
**Speicher:** 200MB

```bash
docker build -t ultimaxnova-prod -f Dockerfile.prod .
docker run -p 8000:8000 ultimaxnova-prod
```

**Enthält:**
- PHP 8.6-cli
- Composer (nur Production-Dependencies)
- Health-Check
- Minimal alles (keine Test-Tools)

**Gut für:**
- Deployment
- Kleine Image-Größe
- Production-Ready

---

## 🎯 Welches nutzen?

| Situation | Methode | Zeit | Größe |
|-----------|--------|------|-------|
| **Lokale Tests** | Docker: `docker-compose run phpunit` | ⚡ 30s | 200MB |
| **Coverage Report** | Lokal: `composer test:coverage` | ⚡ 10s | - |
| **Produktion** | Docker: `Dockerfile.prod` | ⚡ 15s | 100MB |
| **GitHub Actions** | Docker: `Dockerfile` | ⚡ 30s | 200MB |

---

## 📝 docker-compose.yml

```yaml
services:
  phpunit:                    # Dockerfile (all tests)
  phpunit-unit:              # Dockerfile (unit only)
  phpunit-integration:        # Dockerfile (integration only)
```

**Coverage:** Lokal mit `composer test:coverage` (braucht Xdebug)

---

## 🛠️ Tipps

### Speicherproblem?
```bash
# Nutze das kleinere Dockerfile statt .coverage
docker-compose run phpunit     # ~200MB statt ~400MB
```

### Image-Größe reduzieren?
```bash
# Production-Image ist 50% kleiner
docker build -f Dockerfile.prod .
```

### Buildzeit optimieren?
```bash
# Cache nutzen (kein --no-cache)
docker build -t ultimaxnova -f Dockerfile .
```

---

## 📌 Checkliste

- [ ] `Dockerfile` — Für Tests (Standard)
- [ ] `Dockerfile.coverage` — Für Coverage-Reports
- [ ] `Dockerfile.prod` — Für Produktion
- [ ] `docker-compose.yml` — Automatisiert alles

---

## 🚀 Quick Commands

```bash
# Tests (schnell)
docker-compose run phpunit

# Coverage (mit Bericht)
docker-compose run phpunit-coverage

# Produktion (minimal)
docker build -f Dockerfile.prod .

# Mit Make (empfohlen)
open build/coverage/index.html
```
