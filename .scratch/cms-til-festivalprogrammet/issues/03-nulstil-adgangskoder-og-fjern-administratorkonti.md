# 03: Nulstil adgangskoder og fjern administratorkonti

Type: implementation
Status: ready-for-agent
Blocked by: 01

## Hvad skal bygges

Den teknisk ansvarlige kan hjælpe en medarbejder, der har glemt sin adgangskode, og lukke adgangen, når en medarbejder stopper. Begge opgaver udføres fra PhpStorm-terminalen via det eksisterende PHP-script i Docker.

## Acceptkriterier

- [ ] Nulstilling kræver skjult indtastning og bekræftelse af den nye adgangskode, genbruger adgangskodekravene og gemmer en ny hash med `password_hash()`. Den tidligere adgangskode afvises, og den nye virker ved login.
- [ ] Fjernelse af en konto gør fremtidigt login umuligt med kontoen. Nulstilling og fjernelse afslutter alle aktive sessioner for den berørte konto. Andre administratorer kan fortsætte med at bruge deres egne konti.
- [ ] Dokumentationen angiver de konkrete interaktive Docker-kommandoer. Afprøv kommandoerne fra terminalen og verificér de berørte sessioner i browseren.

