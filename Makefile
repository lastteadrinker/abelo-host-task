.PHONY: up seed down logs test

COMPOSE = docker compose -f .docker/compose.yaml
TEST_COMPOSE = docker compose -p blogy-test -f .docker/compose.test.yaml

up:
	$(COMPOSE) up -d --build --wait
	$(COMPOSE) exec -T app php bin/seed.php

seed:
	$(COMPOSE) exec -T app php bin/seed.php

down:
	$(COMPOSE) down

logs:
	$(COMPOSE) logs -f app db

test:
	@trap '$(TEST_COMPOSE) down --volumes' EXIT; \
		$(TEST_COMPOSE) up --build --abort-on-container-exit --exit-code-from tests
