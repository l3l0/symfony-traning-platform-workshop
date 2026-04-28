SHELL := /bin/bash
.DEFAULT_GOAL := start

UID := $(shell id -u)
GID := $(shell id -g)
APP_HTTP_PORT ?= 8080
DOCKER_COMPOSE ?= HOST_UID=$(UID) HOST_GID=$(GID) docker compose
APP_SERVICE ?= app
DB_SERVICE ?= database
LDAP_SERVICE ?= openldap
MAILCATCHER_SERVICE ?= mailcatcher
MESSENGER_TRANSPORT ?= async
EXEC_APP ?= $(DOCKER_COMPOSE) exec -u www-data $(APP_SERVICE)
EXEC_DB ?= $(DOCKER_COMPOSE) exec $(DB_SERVICE)
ARGS ?= about

.PHONY: about bash bash-root behat build check composer-install composer-update console cs-check cs-fix db-create db-fixtures db-init db-migrate db-ready db-shell down health help ldap-check logs mailcatcher-url messenger-consume messenger-demo notifier-demo phpstan phpunit ps reset-db restart start test test-db-create test-db-fixtures test-db-init test-db-migrate up

help: ## Show available targets
	@awk 'BEGIN {FS = ":.*## "}; /^[a-zA-Z0-9_.-]+:.*## / {printf "\033[1;32m%-18s\033[0m %s\n", $$1, $$2}' $(MAKEFILE_LIST) | sort

start: build up composer-install ## Build image, start containers and install dependencies

build: ## Build the workshop containers
	$(DOCKER_COMPOSE) build

up: ## Start the workshop containers in background
	$(DOCKER_COMPOSE) up -d --remove-orphans

down: ## Stop the workshop containers
	$(DOCKER_COMPOSE) down --remove-orphans

restart: down up ## Restart the workshop containers

ps: ## Show container status
	$(DOCKER_COMPOSE) ps

logs: ## Follow application and database logs
	$(DOCKER_COMPOSE) logs -f $(APP_SERVICE) $(DB_SERVICE) $(LDAP_SERVICE) $(MAILCATCHER_SERVICE)

bash: ## Open a shell as www-data in the app container
	$(EXEC_APP) bash

bash-root: ## Open a shell as root in the app container
	$(DOCKER_COMPOSE) exec $(APP_SERVICE) bash

console: ## Run Symfony console command, use ARGS='about'
	$(EXEC_APP) php bin/console $(ARGS)

about: ## Show Symfony runtime information
	$(MAKE) console ARGS='about'

composer-install: ## Install Composer dependencies inside the container
	$(EXEC_APP) composer install

composer-update: ## Update Composer dependencies inside the container
	$(EXEC_APP) composer update

phpunit: ## Run the PHPUnit test suite
	$(MAKE) test-db-init
	$(EXEC_APP) php bin/phpunit

test: phpunit ## Run the current automated tests

behat: ## Run Behat acceptance scenarios on the Symfony test kernel
	$(MAKE) test-db-init
	$(EXEC_APP) vendor/bin/behat --colors

phpstan: ## Run PHPStan static analysis
	$(EXEC_APP) vendor/bin/phpstan analyse --memory-limit=512M

cs-check: ## Run PHP CS Fixer in dry-run mode
	$(EXEC_APP) vendor/bin/php-cs-fixer fix --dry-run --diff --verbose

cs-fix: ## Fix PHP coding standards issues
	$(EXEC_APP) vendor/bin/php-cs-fixer fix --verbose

check: ## Run the full quality gate for code style, static analysis and tests
	$(MAKE) cs-check
	$(MAKE) phpstan
	$(MAKE) phpunit
	$(MAKE) behat

db-ready: ## Check PostgreSQL readiness
	$(EXEC_DB) bash -lc 'pg_isready -U "$$POSTGRES_USER" -d "$$POSTGRES_DB"'

db-shell: ## Open a PostgreSQL shell
	$(EXEC_DB) bash -lc 'psql -U "$$POSTGRES_USER" -d "$$POSTGRES_DB"'

db-create: ## Create the development database if it does not exist
	$(MAKE) console ARGS='doctrine:database:create --if-not-exists'

db-migrate: ## Run Doctrine migrations on the development database
	$(MAKE) console ARGS='doctrine:migrations:migrate --no-interaction'

db-fixtures: ## Load demo fixtures into the development database
	$(MAKE) console ARGS='doctrine:fixtures:load --no-interaction'

db-init: db-create db-migrate db-fixtures ## Prepare schema and demo data for the development database

test-db-create: ## Create the test database if it does not exist
	$(EXEC_APP) php bin/console doctrine:database:create --if-not-exists --env=test

test-db-migrate: ## Run Doctrine migrations on the test database
	$(EXEC_APP) php bin/console doctrine:migrations:migrate --no-interaction --env=test

test-db-fixtures: ## Load demo fixtures into the test database
	$(EXEC_APP) php bin/console doctrine:fixtures:load --no-interaction --env=test

test-db-init: test-db-create test-db-migrate test-db-fixtures ## Prepare schema and fixtures for the test database

reset-db: ## Remove containers with PostgreSQL and OpenLDAP volumes for a clean workshop state
	$(DOCKER_COMPOSE) down -v --remove-orphans

health: ## Smoke-check Apache/docroot via the static health endpoint
	curl -fsS "http://localhost:$(APP_HTTP_PORT)/healthz.txt"

ldap-check: ## Smoke-check the OpenLDAP connection through Symfony LDAP
	$(MAKE) console ARGS='app:ldap:check'

messenger-demo: ## Dispatch the demo sync and async enrollment messages
	$(MAKE) console ARGS='app:messenger:demo'

messenger-consume: ## Consume one queued Messenger message, use MESSENGER_TRANSPORT=async
	$(MAKE) console ARGS='messenger:consume $(MESSENGER_TRANSPORT) --limit=1 -vv'

notifier-demo: ## Send a demo enrollment confirmation email through Symfony Notifier
	$(MAKE) console ARGS='app:notifier:demo'

mailcatcher-url: ## Show the local MailCatcher inbox URL
	@echo "http://localhost:$${MAILCATCHER_HTTP_PORT:-1080}"
