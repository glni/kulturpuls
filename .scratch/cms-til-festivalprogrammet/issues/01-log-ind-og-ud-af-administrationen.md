# 01: Log ind og ud af administrationen

Type: implementation
Status: resolved
Blocked by: None (can start immediately)

## Hvad skal bygges

Den teknisk ansvarlige kan klargøre databasen og oprette en administrator fra PhpStorm-terminalen i Docker. Administratoren kan derefter logge ind på `/admin/`, åbne en beskyttet administrationsside og logge ud igen.

## Acceptkriterier

- [x] En frisk Docker-installation opretter `admin_users`. Den dokumenterede migrationskommando kan køres to gange på en eksisterende database og bevarer eksisterende tabeller, relationer og data.
- [x] Tabellen har præcis `id` som auto-increment-primærnøgle, et obligatorisk brugernavn, der er unikt på tværs af store og små bogstaver, og et obligatorisk `password_hash`.
- [x] En dokumenteret interaktiv Docker-kommando kører det lokale PHP-script uden for Apache-dokumentroden. Ved oprettelse indtastes adgangskoden to gange med skjult indtastning. Adgangskoden skal have mindst 10 tegn og må indeholde mellemrum. Hele adgangskoden bruges ved hashing og kontrol.
- [x] Konti gemmes med `password_hash()` og kontrolleres med `password_verify()`. To personlige konti kan logge ind med samme rettigheder. Ugyldige logins får samme fejlbesked, og gentagne forsøg begrænses.
- [x] En gæst bliver bedt om at logge ind ved adgang til den beskyttede side. Brug en serverstyret session med nyt sessions-id ved login, kontrollér adgang på serveren, og gør adgangskontrollen tilgængelig for efterfølgende administrationssider og handlinger.
- [x] **Log ud** er synlig på beskyttede administrationssider og afslutter sessionen via POST med CSRF-beskyttelse. Sessionen udløber efter 30 minutters inaktivitet eller senest efter 8 timer.
- [x] Login følger KULTURPULS’ farver, typografi og knapstil. Festivalprogrammet kan stadig åbnes uden login, og den offentlige navigation bevares. Dokumentationen beskriver HTTPS ved drift over nettet.

## Answer

`/admin/` giver adgang til den beskyttede side `/admin/oversigt.php`. [README.md](../../../README.md) beskriver migration, kontooprettelse og HTTPS.

I et særskilt Docker-miljø blev den friske installation, migration kørt to gange, skjult kontooprettelse og adgang for to forskellige konti verificeret, inklusive et brugernavn på 80 Unicode-tegn. HTTP-testene dækkede også afviste loginforsøg, nyt sessions-id, CSRF, logout og begge udløbsgrænser. I Edge førte et gæstebesøg på den beskyttede side til loginformularen. Login og logout med begge konti blev verificeret med HTTP-testene.

