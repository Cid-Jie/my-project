# Mon Projet Docker Symfony + Vue + MariaDB + Traefik

## Stack
- Backend : Symfony + PHP + Apache
- Frontend : Vue
- Base de données : MariaDB + Adminer pour l'interface
- Reverse Proxy : Traefik v3
- Orchestration : Docker Compose

## Prérequis
- Docker
- Docker Compose
- Ajouter ces lignes dans `/etc/hosts` (ou `C:\Windows\System32\drivers\etc\hosts` sur Windows) :
127.0.0.1 api.local
127.0.0.1 vue.local
127.0.0.1 db.localhost

## Lancer le projet

1. Cloner le repo :
```bash
git clone git@github.com:ton-org/mon-projet.git
cd mon-projet
```

2. Créer le fichier `.env` à partir du fichier `.env.example` :
```bash
cp .env.example .env
```

3. Construire et démarrer les containers :
```bash
docker compose up --build -d
```

4. Installer les dépendances :
```bash
docker compose exec -it backend bash
composer install
```

5. Accéder à l'interface d'administration de MariaDB :
```bash
http://db.localhost:8080
```

6. Accéder à l'interface de l'API :
```bash
http://api.local:80
```

7. Accéder à l'interface de l'application :
```bash
http://vue.local:80
```

## Stopper le projet
```bash
docker compose down
```
