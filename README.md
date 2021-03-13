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
bin/deploy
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

## Translations

```sh
# Set the DEFAULT_LOCALE environment variable so the XLF-files will have the correct source-language
DEFAULT_LOCALE=en bin/console translation:update --force da
# Mark default translations as “Needs work”.
sed -i '' 's/\<target\>__/\<target state="needs-l10n"\>__/' translations/*.xlf
# Dump JavaScript translations
bin/console bazinga:js-translation:dump assets/ --format=json --merge-domains
```
