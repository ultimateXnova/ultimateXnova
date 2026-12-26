# Docker Troubleshooting

## ❌ "No space left on device"

### Symptom
```
ERROR: process "/bin/sh -c apt-get update..." did not complete successfully: 
exit code: 100: No space left on device
```

### Lösung (kurz)
```bash
# 1. Speicher freigeben
docker system prune -a --volumes -f

# 2. Docker Neustart
# → Docker Desktop schließen & neustarten

# 3. Erneut bauen
docker-compose build --no-cache
```

### Lösung (thorough)
1. **Öffne Docker Desktop** → Settings
2. **Gehe zu "Resources"**
3. **Erhöhe "Disk image size":**
   - Standard: 64GB
   - Besser: 100GB+
   - Dann: **Apply & Restart**
4. **Terminal:**
   ```bash
   docker system prune -a --volumes -f
   docker-compose build --no-cache
   ```

---

## ❌ "docker-compose: command not found"

### Lösung
```bash
# Check if Docker Desktop is installed
which docker

# If not, install: https://www.docker.com/products/docker-desktop
# After install:
docker-compose --version
```

---

## ❌ Build hängt / ist extrem langsam

### Ursachen
- Docker Desktop hat zu wenig RAM
- Netzwerk-Probleme beim Downloaden von Base-Images

### Lösung
1. **Docker Desktop:** Settings → Resources
   - Mindestens 4GB RAM zuweisen
   - Mindestens 2 CPUs
2. **Oder:** Von schnellerem Netzwerk bauen
3. **Oder:** Mit lokalem DNS-Cache:
   ```bash
   docker-compose build --no-cache --progress=plain
   ```

---

## ❌ "Failed to fetch php:8.6-cli-alpine"

### Ursache
- Base-Image kann nicht downloadet werden
- Netzwerk-Problem oder Registry ist down

### Lösung
```bash
# 1. Internet/Netzwerk check
ping docker.io

# 2. Docker Restart
# → Docker Desktop schließen & neustarten

# 3. Mit Retry bauen
docker-compose build --no-cache --progress=plain

# 4. Alternative Base-Image
# → Edit Dockerfile, nutze debian statt alpine
```

---

## ❌ "Exited with code 1" beim Test-Run

### Symptom
```
docker-compose run phpunit
> Exited with code 1
```

### Lösung
```bash
# Mit verbose output
docker-compose run phpunit --verbose

# Oder in Container gehen
docker-compose run phpunit bash
# dann: composer test
```

---

## ❌ Permission denied on build/

### Symptom
```
Permission denied: ./build/coverage/index.html
```

### Lösung
```bash
# Besitzerrechte ändern
sudo chown -R $(id -u):$(id -g) build/

# Oder via Docker
docker-compose run phpunit bash
chmod -R 755 build/
```

---

## ❌ "composer: command not found" in Container

### Ursache
Composer nicht richtig installiert im Image

### Lösung
```bash
# Check Dockerfile
grep -A2 "composer" Dockerfile

# Falls Problem: Neu bauen
docker-compose build --no-cache --progress=plain
```

---

## ✅ Tipps für reibungslosen Betrieb

```bash
# 1. Nach längerer Pause: Cleanup & Fresh Build
docker system prune -a --volumes -f
docker-compose build --no-cache

# 2. Bei jedem Fehler: Check Docker Desktop
# → Ist es am Laufen?
# → Ressourcen OK?
# → Neustart versucht?

# 3. Einzelnen Test debuggen
docker-compose run phpunit tests/Unit/DatabaseTest.php

# 4. In Container gehen (für Manual-Tests)
docker-compose run phpunit bash
# dann: ls -la, php -v, composer test, etc.

# 5. Container stoppen
docker-compose down
```

---

## 🆘 Wenn alles Else fehlschlägt

```bash
# 1. Komplette Docker Cleanup
docker system prune -a --volumes -f
docker ps -a | xargs docker rm -f 2>/dev/null
docker images | xargs docker rmi -f 2>/dev/null

# 2. Docker Desktop komplett neustarten
# → App schließen
# → 30 Sekunden warten
# → App neu öffnen

# 3. Frisch bauen
docker-compose build --no-cache --progress=plain

# 4. Test laufen
docker-compose run phpunit
```

---

## 📊 Lokale Alternative (ohne Docker)

Falls Docker Probleme bleiben, local testen:

```bash
# Braucht: PHP 8.6+ + Xdebug/PCOV
php --version
php -m | grep xdebug

# Dann:
composer test          # Ohne Coverage
composer test:coverage # Mit Coverage Report
```

Wenn Xdebug/PCOV nicht installiert:
```bash
# macOS (via Homebrew)
brew install php@8.6
brew install xdebug

# Linux
# → System-spezifisch, siehe php.net/manual
```
