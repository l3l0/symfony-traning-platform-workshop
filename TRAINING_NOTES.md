# Training Notes

Ten plik zbiera wskazowki specyficzne dla prowadzenia szkolenia i pracy uczestnikow. Nie jest czescia projektowego runbooka.

## Tipy operacyjne

- `make` stawia cale lokalne srodowisko i jest komenda startowa, od ktorej warto zaczynac live coding.
- `make reset-db` przywraca czysty stan bazy, co przydaje sie przed powtorka modulu albo po nieudanej migracji.
- `make health` jest najszybszym smoke testem infrastruktury.
- `make about` dobrze nadaje sie na pierwszy checkpoint, bo pokazuje wersje Symfony i PHP z realnego runtime.

## Tipy dydaktyczne

- Przy pierwszym uruchomieniu warto pokazac uczestnikom, ze root `/` moze zwracac `404`, dopoki nie dodamy pierwszej trasy aplikacyjnej.
- Zmiany portow najlepiej robic przez `export APP_HTTP_PORT=... DATABASE_PORT=...`, a nie przez jednorazowe inline override, zeby kolejne komendy widzialy ten sam kontrakt.
- Ostrzezenie Composera na PHP `8.5` jest obecnie nieblokujace i nie oznacza bledu projektu.
