COMPOSE := docker compose -f docker-compose.yml

.PHONY: up down build logs sh

up:
	$(COMPOSE) up -d

down:
	$(COMPOSE) down

build:
	$(COMPOSE) build

logs:
	$(COMPOSE) logs -f

sh:
	$(COMPOSE) exec php sh

# Примеры:
#   $(COMPOSE) exec php composer install
#   $(COMPOSE) exec php php yii migrate
