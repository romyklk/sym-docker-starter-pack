# --------------------------------#
# Makefile for the "make" command
# --------------------------------#

DOCKER_DEV= docker compose

## ----- Docker dev -----
run: ## docker run
	$(DOCKER_DEV) up -d

ps: ## docker ps
	$(DOCKER_DEV) ps

build: ## docker build
	$(DOCKER_DEV) up --force-recreate --build -d

stop: ## docker stop
	$(DOCKER_DEV) stop

exec: ## docker exec
	$(DOCKER_DEV) exec apache bash

install: ## docker exec
	$(DOCKER_DEV) exec apache composer install

restart: ## docker restart
	$(DOCKER_DEV) restart

down: ## docker down
	$(DOCKER_DEV) down

## ----- Project -----
init: ## Initialize the project
	$(DOCKER_DEV) exec apache composer install

shell: ## Enter to apache container
	$(DOCKER_DEV) exec apache bash

compile: ## clean cache/delete assets and compile new assets
	$(DOCKER_DEV) exec apache sh -c 'php bin/console cache:clear --no-warmup && rm -rf public/assets/* && php bin/console asset-map:compile'

## ----- Help -----
help: ## Display this help
	@grep -E '(^[a-zA-Z0-9_-]+:.*?##.*$$)|(^##)' $(MAKEFILE_LIST) | awk 'BEGIN {FS = ":.*?## "}{printf "\033[32m%-30s\033[0m %s\n", $$1, $$2}' | sed -e 's/\[32m##/[33m/'