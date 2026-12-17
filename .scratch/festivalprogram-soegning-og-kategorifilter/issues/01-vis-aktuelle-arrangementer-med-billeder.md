# 01: Vis aktuelle arrangementer med billeder

**What to build:** Gæsten ser kommende og igangværende arrangementer fra MySQL i festivalprogrammet. Arrangementskortet og detaljedialogen viser samme billede og de relevante oplysninger om arrangementet.

**Blocked by:** Ingen (kan startes med det samme).

**Type:** implementation

**Status:** resolved

- [x] Festivalprogrammet bruger de faktiske arrangementer og deres kategorier fra MySQL. Kommende og igangværende arrangementer vises med tidligste starttid først, og afsluttede arrangementer udelades.
- [x] Et arrangement med en sluttid udgår ved sluttidspunktet, også efter midnat. Et arrangement uden sluttid vises resten af startdagen. Sammenligning og visning bruger festivalens lokale dato og tid.
- [x] Billedfilen ligger i public/assets, og arrangementet gemmer billedets filnavn i MySQL. Eksisterende arrangementer og testdata har billeder, så alle arrangementer i programmet kan vises med billede.
- [x] Kort og detaljedialog viser den samme billedfil fra public/assets ud fra filnavnet på arrangementet.
- [x] Kort og dialog viser starttid, sted og pris. Vis 0 kr. som “Gratis” og en manglende pris som “Pris ikke oplyst”. Dialogen viser også beskrivelse, scene, aldersgrænse og sluttid, hvor oplysningerne er angivet.
- [x] Hvis programmet ikke har aktuelle arrangementer, vises “Der er ingen kommende eller igangværende arrangementer lige nu”.
- [x] Kontrollér festivalprogrammet i browseren mod lokal MySQL med kendte kommende, igangværende og afsluttede arrangementer, inklusive en sluttid efter midnat og start i dag eller i går uden sluttid. Brug mindst to arrangementer med forskellige billedfiler og kontrollér, at hvert kort og dets dialog viser det rigtige billede. Afprøv også det tomme program og visning af pris og valgfrie oplysninger.

## Answer

Festivalprogrammet viser aktuelle arrangementer fra MySQL med billeder, priser og valgfrie detaljer. Alle 15 eksisterende arrangementer blev knyttet til deres billedfiler i public/assets ved hjælp af filnavnet i MySQL. En separat Compose-instans med en frisk MySQL-volume blev brugt til at kontrollere importen, programmet og detaljedialogerne i Edge.
