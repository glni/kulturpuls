# 03: Søg i titel, beskrivelse og sted

**What to build:** Gæsten kan søge i festivalprogrammet og kombinere søgningen med en kategori. Søgning og kategorivalg kan genåbnes og deles via URL’en.

**Blocked by:** 02 – Filtrér arrangementer efter kategori.

**Status:** resolved

- [x] Gæsten kan sende søgningen med Enter eller en Søg-knap via GET-formularen uden JavaScript.
- [x] Søgningen matcher orddele og sammenhængende fraser i mindst ét af felterne titel, beskrivelse eller sted. Store og små bogstaver giver samme træffere. Et tomt søgefelt giver ingen tekstafgrænsning.
- [x] Når søgning og kategori er aktive, skal begge kriterier matche. Søgning bevarer den valgte kategori, og kategoriskift, inklusive “Alle”, bevarer søgeteksten.
- [x] En genåbnet eller delt URL genskaber søgetekst, kategorivalg og den tilsvarende visning af aktuelle arrangementer.
- [x] Ved nul træffere i et ellers aktivt program vises “Ingen arrangementer matcher din søgning eller kategori” med et link, der rydder både tekst og kategorivalg. Programmet viser den særskilte besked, hvis det slet ikke har aktuelle arrangementer.
- [x] Kontrollér i browseren mod lokal MySQL træffere i hvert søgefelt, orddele, fraser, forskellig brug af store og små bogstaver, kategoriskift, delt URL og nulstilling.
- [x] Kontrollér, at et kort fundet via søgning og kategori viser samme arrangementsbillede som den tilhørende detaljedialog. Dialogen blev åbnet i Edge, og billedelementernes URL blev sammenlignet via HTTP.

## Answer

GET-formularen sender søgeteksten som `q` og kategorien som `category`. Søg er formularens første submitknap og bevarer den aktive kategori ved indsendelse. MySQL matcher en sammenhængende tekststreng i titel, beskrivelse eller sted, uafhængigt af store og små bogstaver. URL’en bevarer også indledende og afsluttende mellemrum.

Kontrollen i Edge mod lokal MySQL omfattede træffere i alle tre felter, orddele, fraser, store og små bogstaver, Søg-knappen, Film og Alle, genåbning af URL, nulstilling og åbning af detaljedialogen. HTTP-kontrollen bekræftede samme billedfil på kortet og i dialogen. Enter blev ikke bekræftet i Edge.
