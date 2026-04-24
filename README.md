# Symfony Workshop Code

Pierwszy inkrement repo przygotowuje tylko kontrakt runtime pod szkolenie. Na tym etapie mamy:

- Symfony 7.4 skeleton,
- Docker Compose z `l3l0/php:8.5-apache-bookworm`,
- PostgreSQL `18.3`,
- `Makefile` do codziennej pracy,
- prosty smoke HTTP i smoke DB.

## Wymagania

- Docker 28+ albo porownywalnie aktualna stabilna wersja,
- Docker Compose v2,
- mozliwosc uruchamiania `docker` z terminala.

## Szybki start

```bash
make start
make about
make db-ready
make health
```

Domyslny adres aplikacji: `http://localhost:8080`.

## Najczestsze komendy

```bash
make help
make bash
make bash-root
make console ARGS='list'
make logs
make reset-db
make down
```

## Notatki techniczne

- `make start` najpierw podnosi uslugi, a potem wykonuje `composer install` wewnatrz dzialajacego kontenera aplikacji.
- Build przekazuje aktualne hostowe `UID/GID`, zeby Apache i CLI pracowaly na plikach bez typowych problemow z uprawnieniami.
- `DATABASE_URL` jest ustawiony z gory pod kontener `database`, ale Doctrine dojdzie dopiero w kolejnym module.
- `public/healthz.txt` istnieje tylko jako infrastrukturalny smoke endpoint dla tego kroku.
- `make reset-db` usuwa kontenery i named volume PostgreSQL, gdy potrzebny jest czysty stan cwiczen.

## Zmiana portow

Mozesz nadpisac port HTTP lub port PostgreSQL przez zmienne srodowiskowe eksportowane w shellu:

```bash
export APP_HTTP_PORT=8081 DATABASE_PORT=54330
make start
make health
```
