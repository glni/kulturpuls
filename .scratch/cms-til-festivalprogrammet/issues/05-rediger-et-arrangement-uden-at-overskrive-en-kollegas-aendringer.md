# 05: Redigér et arrangement uden at overskrive en kollegas ændringer

Type: implementation
Status: ready-for-agent
Blocked by: 04

## Hvad skal bygges

Administratoren kan redigere et eksisterende arrangement fra oversigten, beholde eller udskifte billedet og se ændringen i det offentlige festivalprogram efter de eksisterende datoregler. Hvis en kollega har gemt først, kan administratoren overføre sine rettelser ud fra den aktuelle version.

## Acceptkriterier

- [ ] **Rediger** åbner en formular med de gemte oplysninger. Formularen genbruger reglerne fra oprettelse. Gemning kræver en gyldig administratorsession og POST med CSRF-beskyttelse. Valideringsfejl angives ved felterne, og brugerens indtastning bevares.
- [ ] Det nuværende gyldige billede bevares, medmindre administratoren vælger et nyt. Hvis det eksisterende billede mangler eller er ugyldigt, kræves en ny upload ved gemning.
- [ ] En gemning afvises, hvis en anden administrator har ændret arrangementet, siden formularen blev åbnet. Vis den aktuelle version og medarbejderens indtastninger, så rettelserne kan overføres. Verificér forløbet med to administratorsessioner.
- [ ] Ved udskiftning må den tidligere fil først fjernes efter en gennemført gemning og kun, hvis filen er uploadet via CMS’et, og intet arrangement længere refererer til den. En mislykket gemning må ikke efterlade en reference til en manglende fil.
- [ ] Efter gemning vender administratoren tilbage til samme søgning og filter. Verificér, at ændret spilletid og billede vises i det offentlige festivalprogram efter dets datoregler, og at andre arrangementer fortsat viser deres eventuelle fælles billede.

