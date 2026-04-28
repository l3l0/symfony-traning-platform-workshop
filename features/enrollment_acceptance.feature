Feature: Kryteria akceptacyjne zapisu na szkolenie
  W celu potwierdzenia, ze glowny flow szkoleniowy dziala z perspektywy biznesu
  Jako zespol rozwijajacy platforme certyfikacji
  Chcemy opisac najwazniejsze zachowania jezykiem acceptance criteria

  Scenario: Uczestnik zapisuje sie na kurs i widzi podsumowanie
    Given uczestnik "participant@example.com" jest zalogowany
    When zapisuje sie na kurs "symfony-foundations" jako "Behat Candidate"
    Then widzi podsumowanie zapisu dla "Behat Candidate"
    And podsumowanie zawiera certyfikat

  Scenario: Anonimowy uzytkownik nie moze otworzyc formularza zapisu
    When anonimowy uzytkownik otwiera formularz zapisu "symfony-foundations"
    Then zostaje przekierowany do logowania
