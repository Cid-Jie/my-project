## Stack

- Backend : Symfony + Php + Apache
- Frontend : Vue
- DB: MariaDB + Adminer pour l'interface de gestion
- Reverse Proxy : Traefik v3
- Docker Compose : orchestrater les containers

## Lancer le projet

```bash
docker compose up --build -d


## Vérifier l'état des containers

```bash
docker compose ps

## Installer et mettre à jour les dépendances

```bash
docker exec -it backend bash
composer install

## Stopper les containers
docker compose down

