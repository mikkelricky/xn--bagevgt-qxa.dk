# bagevægt.dk

## Installation

Define `APP_ENV` and `DATABASE_URL` in `.env.local` and run `bin/deploy` (which
see for installation details).

### Load units

```sh
# Install development packages
APP_ENV=dev composer install
# Load unit fixtures
APP_ENV=dev bin/console doctrine:fixtures:load --no-interaction --group=unit
# Clean up
composer install
```

## Administration

Run

```sh
bin/console security:encode-password
```

to encode the admin password and set it in `.env.local`:

```env
ADMIN_PASSWORD='$argon2id…'
```

## Development

```sh
docker-compose up --detach
symfony local:server:start
```

## Running tests

```sh
bin/console doctrine:fixtures:load --no-interaction
bin/phpunit
```
