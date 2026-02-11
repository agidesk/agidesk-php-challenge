# Agidesk PHP Challenge

A full-stack coding challenge designed for technical interviews at Agidesk, focused on evaluating problem-solving, architecture, and development best practices.

### Tech Stack

| Layer | Technology |
|-------|-----------|
| Backend | CodeIgniter 4.7, PHP 8.4 |
| Database | MySQL 8, Redis 7 |
| Frontend | jQuery 3.7, Semantic UI (Fomantic) 2.9, TailwindCSS 4 |
| API Docs | Swagger-PHP 6 (PHP 8 attributes), Swagger UI |
| DevOps | Docker, Docker Compose |

## Prerequisites

- [Docker Desktop](https://www.docker.com/products/docker-desktop/) (Windows/Mac) or Docker Engine + Docker Compose (Linux)
- [WSL](https://learn.microsoft.com/pt-br/windows/wsl/install) (Windows)

## Quick Start

On the terminal, inside the repository, build the containers using Docker:
```bash
docker compose up -d --build
```

Wait for all 3 containers to start (first build takes ~2 minutes), then install the project dependencies:
```bash
docker exec php_challenge_app composer install
docker exec php_challenge_app npm install
```

Run the migrations and seed data:
```bash
docker exec php_challenge_app php spark migrate
docker exec php_challenge_app php spark db:seed DatabaseSeeder
```

The app will be accessible at http://localhost:8090

### Services

| Service | Container | Port | Credentials |
|---------|-----------|------|-------------|
| PHP 8.4 + Apache | `php_challenge_app` | 8090 | — |
| MySQL 8 | `php_challenge_mysql` | 3307 | user: `challenge` / pass: `challenge123` / db: `php_challenge_db` |
| Redis 7 | `php_challenge_redis` | 6380 | — |

> [!NOTE]
> If you have other containers on your Docker, check if the ports above are available before the build. You can change them in the docker-compose.yaml file.

## Project Structure

```
agidesk-php-challenge/
├── app/                        # CodeIgniter 4 application
│   ├── Config/                 # Routes, Database, Filters, Cors
│   ├── Controllers/
│   │   ├── Api/                # REST API controllers (with Swagger attributes)
│   │   └── PageController.php  # Frontend page controller
│   ├── Database/
│   │   ├── Migrations/         # Schema (php spark migrate)
│   │   └── Seeds/              # Seed data (php spark db:seed)
│   ├── Models/                 # Eloquent-style CI4 models
│   └── Views/
│       ├── layout/main.php     # Base layout (scripts, styles, nav)
│       └── pages/              # Page templates (dashboard, project detail)
├── public/                     # Web root (Apache DocumentRoot)
│   ├── assets/
│   │   ├── css/
│   │   │   ├── app.source.css  # Tailwind source
│   │   │   └── app.css         # Compiled (committed)
│   │   ├── js/
│   │   │   ├── app.js          # Global initializations
│   │   │   ├── components/     # Reusable UI components
│   │   │   └── modules/        # Entity-specific page modules
│   │   └── vendor/             # jQuery, Semantic UI (committed)
│   └── swagger/                # Swagger UI
├── docker/                     # Docker configuration
├── docker-compose.yaml
├── composer.json
└── package.json                # TailwindCSS build
```

## Useful Commands

```bash
# Shell into the app container
docker exec -it php_challenge_app bash

# Generate OpenAPI documentation
docker exec php_challenge_app composer run openapi

# Build TailwindCSS into CSS file
docker exec php_challenge_app npm run css:build

# Watch TailwindCSS changes
docker exec php_challenge_app npm run css:watch
```
