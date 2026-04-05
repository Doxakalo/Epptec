ifeq ($(OS),Windows_NT)
BROWSER_OPEN=cmd /c start
else
BROWSER_OPEN=xdg-open
endif

start:
	docker-compose -f epptec/docker/docker-compose.yml up -d --build
	$(BROWSER_OPEN) http://localhost:8085

end:
	docker-compose -f docker/docker-compose.yml down

restart:
	docker-compose -f epptec/docker/docker-compose.yml down
	docker-compose -f epptec/docker/docker-compose.yml up -d --build
	$(BROWSER_OPEN) http://localhost:8085

fish:
	docker exec -it epptec bash

fish-db:
	docker exec -it epptec-db bash

migrate:
	docker exec -it epptec bash -c "cd migration && php migration-core.php"

commit:
	@git add .
	@git commit -m "$(m)"
	@git push