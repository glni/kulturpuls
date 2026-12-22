# 01: Log ind og ud af administrationen

Type: implementation
Status: ready-for-agent
Blocked by: None (can start immediately)

## Hvad skal bygges

Den teknisk ansvarlige kan klargøre databasen og oprette en administrator fra PhpStorm-terminalen i Docker. Administratoren kan derefter logge ind på `/admin/`, åbne en beskyttet administrationsside og logge ud igen.

## Acceptkriterier

- [ ] En frisk Docker-installation opretter `admin_users`. Den dokumenterede migrationskommando kan køres to gange på en eksisterende database og bevarer eksisterende tabeller, relationer og data.
- [ ] Tabellen har præcis `id` som auto-increment-primærnøgle, et obligatorisk brugernavn, der er unikt på tværs af store og små bogstaver, og et obligatorisk `password_hash`.
- [ ] En dokumenteret interaktiv Docker-kommando kører det lokale PHP-script uden for Apache-dokumentroden. Ved oprettelse indtastes adgangskoden to gange med skjult indtastning. Adgangskoden skal have mindst 10 tegn og må indeholde mellemrum. Hele adgangskoden bruges ved hashing og kontrol.
- [ ] Konti gemmes med `password_hash()` og kontrolleres med `password_verify()`. To personlige konti kan logge ind med samme rettigheder. Ugyldige logins får samme fejlbesked, og gentagne forsøg begrænses.
- [ ] En gæst bliver bedt om at logge ind ved adgang til den beskyttede side. Brug en serverstyret session med nyt sessions-id ved login, kontrollér adgang på serveren, og gør adgangskontrollen tilgængelig for efterfølgende administrationssider og handlinger.
- [ ] **Log ud** er synlig på beskyttede administrationssider og afslutter sessionen via POST med CSRF-beskyttelse. Sessionen udløber efter 30 minutters inaktivitet eller senest efter 8 timer.
- [ ] Login følger KULTURPULS’ farver, typografi og knapstil. Festivalprogrammet kan stadig åbnes uden login, og den offentlige navigation bevares. Dokumentationen beskriver HTTPS ved drift over nettet.

