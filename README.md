# Epptec Project

- **Autor:** Václav Balek
- **URL:** [http://localhost:8085](http://localhost:8085)
- Tento projekt používá **Docker** pro spuštění aplikace. Makefile usnadňuje práci, ale vše lze spustit i bez něj.

## Technologie

- Php 8.2
- Bootstrap
- PDO
- MariaDb

## Soubory

- Vše je směřováno na `index.php`
- Řešení vyhledávání v databázi je v souboru `app/dbSelector.php`
- Pokud spouštíte projekt bez Dockeru, je potřeba nejprve spustit `migration/migration-structure.php` a potom `migration-sample.php`


## Požadavky

- Docker
- Make (pokud chcete použít Makefile)  

---

## Verze s Makefile

### Spuštění projektu

```bash
make start
```

- Spustí Docker kontejnery (`epptec/docker/docker-compose.yml`)
- Sestaví image, pokud nejsou aktuální

### Zastavení kontejnerů

```bash
make end
```

### Restart kontejnerů

```bash
make restart
```

### Přístup do kontejnerů

- Do aplikace:

```bash
make fish
```

- Do databáze:

```bash
make fish-db
```

### Migrace databáze

- Struktura:

```bash
make migrate-structure
```

- Vzorová data:

```bash
make migrate-sample
```

## Verze bez Makefile

### Spuštění projektu

```bash
docker-compose -f epptec/docker/docker-compose.yml up -d --build
```

### Zastavení kontejnerů

```bash
docker-compose -f docker/docker-compose.yml down
```

### Restart kontejnerů

```bash
docker-compose -f epptec/docker/docker-compose.yml down
docker-compose -f epptec/docker/docker-compose.yml up -d --build
```

### Přístup do kontejnerů

- Do aplikace:

```bash
docker exec -it epptec bash
```

- Do databáze:

```bash
docker exec -it epptec-db bash
```

### Migrace databáze

- Struktura:

```bash
docker exec -it epptec bash -c "cd migration && php migration-structure.php"
```

- Vzorová data:

```bash
docker exec -it epptec bash -c "cd migration && php migration-sample.php"
```


