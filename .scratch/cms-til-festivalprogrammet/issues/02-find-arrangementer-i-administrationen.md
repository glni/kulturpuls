# 02: Find arrangementer i administrationen

Type: implementation
Status: ready-for-agent
Blocked by: 01

## Hvad skal bygges

Administratorer lander efter login på en oversigt, hvor de kan finde både aktuelle og afsluttede arrangementer i den eksisterende database.

## Acceptkriterier

- [ ] Oversigten kræver en gyldig administratorsession. Ingen arrangementsoplysninger fra administrationen vises for en uautoriseret bruger.
- [ ] Oversigten viser som standard kommende og igangværende arrangementer efter de eksisterende datoregler med tidligste starttid først. Afsluttede arrangementer kan vises med et filter og sorteres med de seneste først.
- [ ] Administratoren kan søge på en del af en titel i den valgte visning. Oversigten viser titel, starttid, sted og kategori. Den aktuelle søgning og det valgte filter fremgår tydeligt, også når der ingen resultater er.
- [ ] Oversigten bruger KULTURPULS’ eksisterende visuelle udtryk, er læsbar på mobil og desktop og viser **Log ud**. Gæster kan fortsat søge og filtrere i det offentlige festivalprogram.

