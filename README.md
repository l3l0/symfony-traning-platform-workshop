# Certification Platform

Symfony 7.4 application for a certification and education platform. The repository provides a local Docker-based runtime, the first web flows, and the baseline quality toolchain for daily work.

## Stack

- Symfony `7.4`
- PHP `8.5` on `l3l0/php:8.5-apache-bookworm`
- PostgreSQL `18.3`
- OpenLDAP through `bitnamilegacy/openldap`
- MailCatcher for local email capture
- Docker Compose
- Makefile-based local workflow
- PHPStan and PHP CS Fixer
- PHPUnit
- Behat with FriendOfBehat SymfonyExtension
- API Platform / OpenAPI
- Symfony LDAP Component
- Symfony Messenger with sync and Doctrine async transports

## Requirements

- Docker 28+ or a comparable current stable release
- Docker Compose v2
- access to the `docker` CLI from the local shell

## Getting Started

Running `make` with no target bootstraps the whole local environment:

```bash
make
```

This command:

1. builds the application image,
2. starts the application, database, OpenLDAP and MailCatcher containers,
3. installs Composer dependencies inside the running application container.

Initialize the development schema and demo catalog data with:

```bash
make db-init
```

After the bootstrap:

```bash
make about
make db-ready
make health
```

Default endpoints:

- application: `http://localhost:8080`
- API entrypoint: `http://localhost:8080/api`
- API docs (Swagger UI): `http://localhost:8080/api/docs`
- OpenAPI spec: `http://localhost:8080/api/docs.jsonopenapi`
- PostgreSQL: `localhost:54329`
- OpenLDAP: `localhost:1389`
- MailCatcher inbox: `http://localhost:1080`
- MailCatcher SMTP: `localhost:1025`

Demo users for the secured flows:

- `participant@example.com` / `symfony-demo`
- `trainer@example.com` / `symfony-demo`

Passwords and role groups are verified by OpenLDAP. The demo roles live in `docker/openldap/workshop.ldif`: `participant@example.com` is a member of `ROLE_USER`, while `trainer@example.com` is a member of `ROLE_TRAINER`.

Public API resources included in the MVP:

- `GET /api/courses`
- `GET /api/courses/{id}`
- `GET /api/certificates`
- `GET /api/certificates/{id}`

The certificate endpoints are intentionally public in this workshop variant, but the payload is limited to non-PII verification data.

## Common Commands

```bash
make help
make bash
make bash-root
make console ARGS='list'
make logs
make db-init
make ldap-check
make messenger-demo
make messenger-consume
make notifier-demo
make mailcatcher-url
make behat
make cs-check
make cs-fix
make phpstan
make check
make test
make reset-db
make down
```

## Development Notes

- The application container runs Apache with `public/` as the document root.
- Host `UID/GID` is passed into the build so the container can work on mounted files without the usual ownership drift.
- `DATABASE_URL` is already wired to the local PostgreSQL container.
- `LDAP_HOST`, `LDAP_BASE_DN`, `LDAP_USERS_DN`, `LDAP_GROUPS_DN` and `LDAP_USER_DN_PATTERN` are already wired to the local OpenLDAP container.
- `MESSENGER_TRANSPORT_DSN` uses the Doctrine transport for the local async queue.
- `MAILER_DSN` uses MailCatcher SMTP, so demo emails are visible in the local MailCatcher inbox.
- `make db-init` creates the development schema, runs migrations, and loads demo catalog fixtures.
- `make db-init` also loads a sample enrollment/certificate used by the API examples.
- `make ldap-check` verifies the Symfony LDAP service, lists demo LDAP users, shows roles resolved from LDAP groups and performs a bind smoke test.
- `make messenger-demo` dispatches one sync audit message and one queued async confirmation message.
- `make messenger-consume` handles one queued async message from the Doctrine transport.
- `make notifier-demo` sends one confirmation email through Symfony Notifier and Mailer.
- `make behat` runs acceptance criteria through the Symfony test kernel.
- `public/healthz.txt` is a simple infrastructure smoke endpoint for runtime verification.
- `make reset-db` removes containers together with PostgreSQL and OpenLDAP named volumes when a clean local state is needed.
- `make test` prepares the test database and runs the PHPUnit suite inside the application container.
- `make check` runs the baseline local quality gate: PHP CS Fixer dry-run, PHPStan, PHPUnit and Behat.

## Port Overrides

You can override the default HTTP, PostgreSQL, OpenLDAP or MailCatcher host ports by exporting environment variables before starting the stack:

```bash
export APP_HTTP_PORT=8081 DATABASE_PORT=54330 LDAP_HOST_PORT=11389 MAILCATCHER_HTTP_PORT=1081
make
make health
```

## Additional Docs

- project-specific training notes: [TRAINING_NOTES.md](TRAINING_NOTES.md)
