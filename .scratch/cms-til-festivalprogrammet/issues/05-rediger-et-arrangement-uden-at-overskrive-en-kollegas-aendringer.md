# 05: Redigér et arrangement uden at overskrive en kollegas ændringer

Type: implementation
Status: resolved
Blocked by: 04

## Hvad skal bygges

Administratoren kan redigere et eksisterende arrangement fra oversigten, beholde eller udskifte billedet og se ændringen i det offentlige festivalprogram efter de eksisterende datoregler. Hvis en kollega har gemt først, kan administratoren overføre sine rettelser ud fra den aktuelle version.

## Acceptkriterier

- [x] **Rediger** åbner en formular med de gemte oplysninger. Formularen genbruger reglerne fra oprettelse. Gemning kræver en gyldig administratorsession og POST med CSRF-beskyttelse. Valideringsfejl angives ved felterne, og brugerens indtastning bevares.
- [x] Det nuværende gyldige billede bevares, medmindre administratoren vælger et nyt. Hvis det eksisterende billede mangler eller er ugyldigt, kræves en ny upload ved gemning.
- [x] En gemning afvises, hvis en anden administrator har ændret arrangementet, siden formularen blev åbnet. Vis den aktuelle version og medarbejderens indtastninger, så rettelserne kan overføres. Verificér forløbet med to administratorsessioner.
- [x] Ved udskiftning må den tidligere fil først fjernes efter en gennemført gemning og kun, hvis filen er uploadet via CMS’et, og intet arrangement længere refererer til den. En mislykket gemning må ikke efterlade en reference til en manglende fil.
- [x] Efter gemning vender administratoren tilbage til samme søgning og filter. Verificér, at ændret spilletid og billede vises i det offentlige festivalprogram efter dets datoregler, og at andre arrangementer fortsat viser deres eventuelle fælles billede.

## Answer

Oversigtens Rediger-handling åbner arrangementets gemte oplysninger og fører administratoren tilbage til den samme søgning og det samme filter. Oprettelse og redigering bruger den samme formular og de samme feltregler.

Gemningen sammenligner formularens version med den låste arrangementsrække i MySQL. Ved uoverensstemmelse viser siden medarbejderens indtastninger ved siden af en formular med de aktuelle værdier, så medarbejderen kan overføre sine rettelser. Et gyldigt billede kan beholdes. Ved udskiftning bliver den tidligere CMS-upload først fjernet efter gennemført gemning, hvis intet arrangement længere refererer til den.

Verificeret med HTTP mod PHP og MySQL i Docker med to separate administratorkonti. Testen dækkede konflikten og overførsel af rettelser, adgang, CSRF, feltfejl, ugyldigt eksisterende billede, udskiftning af delte billeder, søgning og filter samt offentlig visning og datoregler. Den forudfyldte formular og dens eksisterende billede blev også kontrolleret i Edge.
