# parafiasulmierzyce.pl — wersja testowa

Statyczna strona parafii pw. Wniebowzięcia NMP w Sulmierzycach (HTML + CSS, bez frameworków i bez zewnętrznych czcionek/skryptów — nic nie wysyła danych do Google, więc nie potrzeba banera cookies).

## Strony
- `index.html` — start: godziny Mszy, skrót ogłoszeń, kancelaria, o kościele
- `ogloszenia.html` — ogłoszenia parafialne
- `intencje.html` — intencje mszalne na tydzień
- `sakramenty.html` — chrzest, ślub, pogrzeb, chorzy
- `historia.html` — historia i architektura kościoła
- `kontakt.html` — dane parafii, kancelaria, dojazd

## Podgląd lokalny
```
cd ~/code/parafiasulmierzyce
python3 -m http.server 8080
```
i otwórz http://localhost:8080

## Do uzupełnienia przed publikacją
- prawdziwe godziny Mszy (`index.html`, `intencje.html`)
- godziny kancelarii i numer konta (`index.html`, `kontakt.html`)
- zdjęcia w miejsce pól „Miejsce na zdjęcie” (folder `img/`)
- usunąć pasek „Wersja testowa” i `<meta name="robots" content="noindex">` z każdej strony
- potwierdzić e-mail parafii (diecezja podaje sulmierzyce@diec.pl)
