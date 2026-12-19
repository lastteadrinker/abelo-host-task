.PHONY: up seed down logs

COMPOSE = docker compose -f .docker/compose.yaml

up:
	$(COMPOSE) up -d --build --wait
	$(COMPOSE) exec -T app php bin/seed.php

seed:
	$(COMPOSE) exec -T app php bin/seed.php

down:
	$(COMPOSE) down

logs:
	$(COMPOSE) logs -f app db
