start:
	docker-compose -f epptec/docker/docker-compose.yml up -d --build

end:
	docker-compose -f docker/docker-compose.yml down

restart:
	docker-compose -f epptec/docker/docker-compose.yml down
	docker-compose -f epptec/docker/docker-compose.yml up -d --build

fish:
	docker exec -it epptec bash

fish-db:
	docker exec -it epptec-db bash

migrate-structure:
	docker exec -it epptec bash -c "cd migration && php migration-structure.php"

migrate-sample:
	docker exec -it epptec bash -c "cd migration && php migration-sample.php"

commit:
	@git add .
	@git commit -m "$(m)"
	@git push