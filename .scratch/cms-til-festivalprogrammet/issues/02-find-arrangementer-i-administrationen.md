# 02: Find arrangementer i administrationen

Type: implementation
Status: resolved
Blocked by: 01

## Hvad skal bygges

Administratorer lander efter login på en oversigt, hvor de kan finde både aktuelle og afsluttede arrangementer i den eksisterende database.

## Acceptkriterier

- [x] Oversigten kræver en gyldig administratorsession. Ingen arrangementsoplysninger fra administrationen vises for en uautoriseret bruger.
- [x] Oversigten viser som standard kommende og igangværende arrangementer efter de eksisterende datoregler med tidligste starttid først. Afsluttede arrangementer kan vises med et filter og sorteres med de seneste først.
- [x] Administratoren kan søge på en del af en titel i den valgte visning. Oversigten viser titel, starttid, sted og kategori. Den aktuelle søgning og det valgte filter fremgår tydeligt, også når der ingen resultater er.
- [x] Oversigten bruger KULTURPULS’ eksisterende visuelle udtryk, er læsbar på mobil og desktop og viser **Log ud**. Gæster kan fortsat søge og filtrere i det offentlige festivalprogram.

## Answer

`/admin/oversigt.php` viser kommende og igangværende arrangementer i stigende starttid. Filteret **Afsluttede** viser afsluttede arrangementer i faldende starttid. Begge visninger kan søges på en del af titlen, og GET-formularen bevarer søgning og filter i adressen.

I et særskilt Docker-miljø dækkede HTTP-testene adgangskontrol, logout, datoregler, sortering, titelsøgning, resultatløse søgninger samt offentlig søgning og kategorifiltrering. Standardvisningens layout blev kontrolleret i Edge på desktop og ved 412 pixels.

