<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

# Local development wia docker
- copy .env.example to .env
```bash
cp .env.example .env
```
- (!!! OPTIONAL !!!) set .env variables
- In root directory run
```bash
docker compose up -d --build
docker compose exec app composer install
docker compose exec app php artisan migrate
```
- App console command prefix `docker compose exec app`

# API documentation
Generate API documentation
```bash
docker compose exec app php artisan l5-swagger:generate
```

API documentation available at http://localhost:8080/api/documentation by default (see config/l5-swagger.php for details)

# GraphQL GUI 
For testing queries accessible in dev mode at http://localhost:8080/graphiql (see package documentation)

# GraphQL documentation (only dev)
Available at http://localhost:8080/graphql-docs/
For generating/regenerating docs run:
```bash
docker compose run --rm spectaql
```

# Testing

- Launch tests
```bash
docker compose exec app ./vendor/bin/pest
```

### Project will be available at http://localhost:8080 by default
### Kafka UI available at http://localhost:8081 by default

# Code quality and styling
- from root directory run
```bash
./vendor/bin/pint
```
- Without changes
```bash
./vendor/bin/pint --test
```
- Checking specific directories or files
```bash
./vendor/bin/pint app/Models

./vendor/bin/pint app/Models/User.php
```
- Display changes
```bash
  ./vendor/bin/pint -v
```
