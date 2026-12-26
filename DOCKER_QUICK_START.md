# 🐳 Docker Quick Start

## Minimal Setup

```bash
# Start containers
docker-compose up -d

# Run all tests
docker-compose run phpunit

# Run unit tests only
docker-compose run phpunit-unit

# Run integration tests
docker-compose run phpunit-integration

# View logs
docker-compose logs -f phpunit

# Stop all
docker-compose down
```

## 📁 Architecture

```
Dockerfile          → Production (Apache + PHP + Extensions)
Dockerfile.test     → Tests (CLI + PHP + Extensions) ← NEW
Dockerfile.prod     → Minimal prod image
docker-compose.yml  → 3 Services (phpunit, phpunit-unit, phpunit-integration)
```

## 🎯 Quick Reference

| Command | What |
|---------|------|
| `docker-compose up -d` | Start all containers |
| `docker-compose run phpunit` | Run all tests |
| `docker-compose run phpunit-unit` | Unit tests only |
| `docker-compose logs phpunit` | View test logs |
| `docker-compose down` | Stop everything |
| `docker-compose build --no-cache` | Rebuild images |

## 📊 Important

**Tests in Docker:**
```bash
docker-compose run phpunit
```

**Coverage Report (Local, NOT Docker):**
```bash
composer test:coverage
open build/coverage/index.html
```

Why? Coverage with Xdebug in Docker is too complex. Local is easier.

## 🆘 Issues

**"No space left on device"**
```bash
docker system prune -a
docker volume prune
```

**Container won't start**
```bash
docker-compose down --remove-orphans
docker-compose build --no-cache
docker-compose up -d
```

**Tests failing in Docker but work locally**
- Database issue (expected - use Docker for CI/CD, local for development)
- Run locally: `composer test`
- Run in Docker: `docker-compose run phpunit`

## 📚 More Info

- `LOCAL_TESTING.md` - Running tests locally
- `DOCKERFILE_GUIDE.md` - Understanding the Dockerfiles
- `DOCKER_TROUBLESHOOTING.md` - Detailed troubleshooting
