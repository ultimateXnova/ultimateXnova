.PHONY: help build test test-unit test-integration coverage coverage-open clean shell

help:
	@echo "ultimateXnova Testing Commands"
	@echo "=============================="
	@echo "make build              - Build Docker image"
	@echo "make test               - Run all tests"
	@echo "make test-unit          - Run unit tests only"
	@echo "make test-integration   - Run integration tests only"
	@echo "make coverage           - Generate coverage report"
	@echo "make coverage-open      - Open coverage HTML in browser"
	@echo "make shell              - Open bash in container"
	@echo "make clean              - Remove containers & build artifacts"

build:
	docker-compose build

test:
	docker-compose run phpunit

test-unit:
	docker-compose run phpunit-unit

test-integration:
	docker-compose run phpunit-integration

coverage:
	docker-compose run phpunit-coverage

coverage-open: coverage
	@echo "Opening coverage report..."
	@sleep 2
	open build/coverage/index.html 2>/dev/null || xdg-open build/coverage/index.html 2>/dev/null || echo "Open build/coverage/index.html manually"

shell:
	docker-compose run phpunit bash

clean:
	docker-compose down
	rm -rf build/coverage

local-test:
	composer test

local-coverage:
	composer test:coverage

.DEFAULT_GOAL := help
