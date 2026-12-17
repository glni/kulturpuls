# 03: Søg i titel, beskrivelse og sted

**What to build:** Gæsten kan søge i festivalprogrammet og kombinere søgningen med en kategori. Søgning og kategorivalg kan genåbnes og deles via URL’en.

**Blocked by:** 02 – Filtrér arrangementer efter kategori.

**Status:** ready-for-agent

- [ ] Gæsten kan sende søgningen med Enter eller en Søg-knap via GET-formularen uden JavaScript.
- [ ] Søgningen matcher orddele og sammenhængende fraser i mindst ét af felterne titel, beskrivelse eller sted. Store og små bogstaver giver samme træffere. Et tomt søgefelt giver ingen tekstafgrænsning.
- [ ] Når søgning og kategori er aktive, skal begge kriterier matche. Søgning bevarer den valgte kategori, og kategoriskift, inklusive “Alle”, bevarer søgeteksten.
- [ ] En genåbnet eller delt URL genskaber søgetekst, kategorivalg og den tilsvarende visning af aktuelle arrangementer.
- [ ] Ved nul træffere i et ellers aktivt program vises “Ingen arrangementer matcher din søgning eller kategori” med et link, der rydder både tekst og kategorivalg. Programmet viser den særskilte besked, hvis det slet ikke har aktuelle arrangementer.
- [ ] Kontrollér i browseren mod lokal MySQL træffere i hvert søgefelt, orddele, fraser, forskellig brug af store og små bogstaver, kategoriskift, delt URL og nulstilling. Kontrollér også, at et kort fundet via søgning og kategori viser samme arrangementsbillede som den tilhørende detaljedialog.
