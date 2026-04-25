# Bonus Materials

Ten plik zbiera opcjonalne rozszerzenia po domknieciu glownej sciezki MVP. Bonusy nie sa wymagane do przejscia trzydniowego warsztatu, ale daja sensowny material dla szybszych uczestnikow albo jako zadanie domowe po szkoleniu.

## Zasady pracy z bonusem

- Bonus uruchamiamy dopiero po przejsciu glownego checkpointu dla danego bloku.
- Bonus nie moze psuc kontraktu `make`, `make test` i `make check`.
- Kazdy bonus powinien miec jasny efekt biznesowy albo techniczny, a nie byc tylko “dodatkowym frameworkiem”.

## Bonus 1 - Behat i SymfonyExtension

**Cel**
- Pokazac acceptance criteria na poziomie biznesowym dla glownego flow zapisu.

**Zakres**
- dodac `behat/behat` i `friends-of-behat/symfony-extension` jako zaleznosci developerskie,
- przygotowac `behat.yml.dist`,
- dodac pierwszy scenariusz `features/enrollment.feature`,
- dodac target `make behat`.

**Pierwszy scenariusz**

```gherkin
Feature: Enrollment
  Scenario: Participant enrolls in a course
    Given the course "symfony-foundations" exists
    And I am signed in as "participant@example.com"
    When I open "/catalog/symfony-foundations/enroll"
    And I submit the enrollment form with valid data
    Then I should see the enrollment summary
    And I should see an issued certificate
```

**Done definition**
- `vendor/bin/behat` przechodzi lokalnie,
- scenariusz opisuje zachowanie biznesowe, a nie implementacje kontrolera,
- glowne testy `make test` i `make check` pozostaja zielone.

## Bonus 2 - Write API dla zapisu

**Cel**
- Rozszerzyc MVP o kontrolowany write endpoint zamiast zostawiac tylko tor webowy.

**Zakres**
- dodac `POST /api/enrollments`,
- uzyc DTO/input zamiast wystawiania encji `Enrollment` jeden do jednego,
- zwrocic bezpieczna odpowiedz z tokenem summary albo URI nowego zasobu,
- dopisac test kontraktu API i walidacji.

**Done definition**
- write API nie ujawnia PII ponad ustalony kontrakt,
- OpenAPI dokumentuje request i response,
- scenariusze negatywne walidacji sa pokryte testami.

## Bonus 3 - Quality gate w CI

**Cel**
- Przeniesc lokalny kontrakt `make check` do pipeline'u CI.

**Zakres**
- dodac workflow GitHub Actions uruchamiany na `push` i `pull_request`,
- zbudowac runtime aplikacji w kontenerach albo odtworzyc minimalne zaleznosci bez Compose,
- odpalic przynajmniej `make check`.

**Done definition**
- pull request dostaje jeden czytelny status quality gate,
- lokalne i zdalne checki uruchamiaja ten sam zestaw walidacji,
- blad w stylu, statycznej analizie albo testach blokuje merge.

## Bonus 4 - Uzytkownik w bazie zamiast provider in-memory

**Cel**
- Pokazac naturalny kolejny krok po warsztatowym MVP.

**Zakres**
- dodac encje `User`,
- przeniesc demo konta z `security.yaml` do fixtures i Doctrine,
- utrzymac `ROLE_USER` i `ROLE_TRAINER`,
- dopisac migracje, fixtures i testy logowania.

**Done definition**
- logowanie dziala bez provider `memory`,
- runbook pozostaje prosty dla lokalnego uruchomienia,
- demo konta dalej pozwalaja odtworzyc checkpoint uczestnika i trenera.
