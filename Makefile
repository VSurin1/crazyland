COMPOSE := cd server && docker compose

.PHONY: build migrate laravel-clear api-routes backend-lint test

build:
	$(COMPOSE) exec -T frontend npm run build

migrate:
	$(COMPOSE) exec -T app php artisan migrate

laravel-clear:
	$(COMPOSE) exec -T app php artisan optimize:clear

api-routes:
	$(COMPOSE) exec -T app php artisan route:list --path=api

backend-lint:
	$(COMPOSE) exec -T app vendor/bin/pint --test $(PINT_ARGS)

test:
	$(COMPOSE) exec -T \
	  -e APP_ENV=testing -e APP_CONFIG_CACHE=/tmp/crazyland-phpunit-config.php \
	  -e DB_CONNECTION=sqlite -e DB_DATABASE=:memory: -e DB_URL= \
	  -e CACHE_STORE=array -e SESSION_DRIVER=array -e QUEUE_CONNECTION=sync \
	  app php artisan test $(TEST_ARGS)
