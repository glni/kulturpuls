# 02: Filtrér arrangementer efter kategori

**What to build:** Gæsten kan afgrænse festivalprogrammet til én kategori eller se arrangementer i alle kategorier. Kategorivalget kan genåbnes og deles via URL’en.

**Blocked by:** 01 – Vis aktuelle arrangementer med billeder fra MySQL.

**Status:** resolved

- [x] Festivalprogrammet viser kategorierne fra MySQL, også kategorier uden aktuelle arrangementer og kategorier med nul træffere i den aktuelle visning.
- [x] Gæsten kan vælge én kategori ad gangen. Kun aktuelle arrangementer i den valgte kategori vises. “Alle” fjerner kategoriafgrænsningen.
- [x] Kategorivalget sendes med en almindelig GET-formular, der fungerer uden JavaScript. Når URL’en genåbnes, vises det aktive kategorivalg og de tilsvarende arrangementer.
- [x] Hvis der er aktuelle arrangementer i programmet, men kategorien giver nul træffere, vises “Ingen arrangementer matcher din søgning eller kategori” sammen med et link, der rydder valget. Et program uden aktuelle arrangementer viser sin egen besked.
- [x] Kontrollér i browseren mod lokal MySQL, at gæsten kan skifte mellem kategorier og “Alle”, genåbne et kategorilink og rydde valget ved nul træffere. Åbn en detaljedialog fra et filtreret kort og kontrollér, at kort og dialog viser samme arrangementsbillede.

## Answer

Kategoriens id følger GET-formularen og genskaber valget ved genåbning. Alle kategorier vises, og festivalprogrammet har særskilte beskeder for nul træffere og et tomt program. Kontrollen i Edge mod lokal MySQL omfattede kategoriskift, nulstilling, begge tomme visninger og samme billede på kort og i detaljedialog.
