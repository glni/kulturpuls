# KULTURPULS

## Klargør administrationen i Docker

Kør kommandoerne fra projektmappen i PhpStorm-terminalen. Ved første installation kopierer du `.env.example` til `.env` og udfylder databaseindstillingerne. Start derefter miljøet med følgende kommando.

```powershell
docker compose up -d --build
```

Ved første installation opretter MySQL automatisk tabellerne og billed- og revisionsfelterne.

### Opgradér et eksisterende MySQL-volumen

Brug samme Compose-projektnavn som hidtil, og tag backup af databasen og et eventuelt `event_uploads`-volumen. Sæt webdelen på pause under opgraderingen, byg PHP-containeren, og start MySQL.

```powershell
docker compose stop php
docker compose build php
docker compose up -d mysql
```

Kør følgende, når MySQL er klar. Udskift `kulturpuls` med værdien af `MYSQL_DATABASE`, hvis du bruger et andet databasenavn. Indtast `MYSQL_ROOT_PASSWORD` ved prompten.

```powershell
docker compose exec mysql mysql --user=root --password kulturpuls
```

Kør følgende ved MySQL-prompten.

```sql
SOURCE /docker-entrypoint-initdb.d/01-admin-users.sql;
SOURCE /docker-entrypoint-initdb.d/migrations/add-event-edit-revision.sql;
EXIT;
```

Kør derefter billedmigrationen, og start webdelen, når migrationen er gennemført uden fejl.

```powershell
docker compose run --rm --no-deps --user www-data php php /var/www/html/admin/migrate-event-images.php
docker compose up -d
```

Alle tre migrationer kan køres igen. Billedmigrationen tilføjer `events.image_filename`, hvis feltet mangler. Den kopierer ældre billeder fra `event_images` til `event_uploads` byte for byte og gemmer først filnavnet, når filen er på plads. Den bevarer den gamle billedtabel, eksisterende filnavne, arrangementsdata og gæsternes gemte henvisninger. Hvis en række giver fejl, viser kommandoen arrangementets id. Ret fejlen og kør samme kommando igen. Ved volumener fra før billedtabellen får arrangementer uden en tidligere billedfil fortsat et tomt billedfelt.

## Bevar billeder uploadet fra administrationen

Kør `docker compose up -d --build` efter opdateringen. Compose monterer det navngivne volumen `event_uploads` under `public/uploads`. Apache serverer billederne som statiske filer, og MySQL gemmer deres filnavne. Eksisterende programbilleder ligger fortsat i `public/assets`.

Opret et aktuelt arrangement med et billede, og åbn arrangementets kort og detaljevisning i festivalprogrammet. Kør derefter følgende fra projektmappen, og genindlæs festivalprogrammet. Arrangementet og billedet skal stadig vises begge steder.

```powershell
docker compose up -d --force-recreate
```

Compose genbruger `event_uploads` og `mysql_data`, når containerne genskabes under samme Compose-projektnavn. Kommandoen `docker compose down -v` sletter begge volumener. Tag backup af både database og uploadvolumen, hvis data skal kunne gendannes.

## Opret en administrator

```powershell
docker compose exec php php /var/www/html/admin/create-user.php anna
```

Udskift `anna` med administratorens personlige brugernavn. Indtast adgangskoden to gange ved de skjulte prompter. Brug mindst 10 tegn. Mellemrum, også først og sidst i adgangskoden, tæller med.

Hvis brugernavnet er `create`, `reset-password` eller `remove`, skal du skrive handlingen `create` før brugernavnet.

Åbn [administrationen](http://127.0.0.1:8080/admin/) og log ind. Efter fem mislykkede forsøg fra samme IP-adresse afvises flere forsøg indtil udløbet af perioden på 15 minutter. Sessionen udløber efter 30 minutters inaktivitet eller senest efter 8 timer.

## Nulstil adgangskoden for en administrator

```powershell
docker compose exec php php /var/www/html/admin/create-user.php reset-password anna
```

Udskift `anna` med administratorens brugernavn. Indtast den nye adgangskode to gange ved de skjulte prompter. De samme adgangskodekrav gælder som ved oprettelse. Vælg en adgangskode, der er forskellig fra den nuværende.

## Fjern en administrator

```powershell
docker compose exec php php /var/www/html/admin/create-user.php remove anna
```

Udskift `anna` med brugernavnet på den konto, du vil fjerne. Kommandoen sletter kontoen med det samme. Ved nulstilling og fjernelse afvises kontoens aktive sessioner, næste gang de bruger administrationen. Andre administratorers sessioner fortsætter.

## HTTPS ved drift over nettet

Kør administrationen over HTTPS, og omdirigér HTTP til HTTPS før login. Hvis en reverse proxy håndterer TLS, skal den betroede serverkonfiguration også signalere HTTPS til PHP via `HTTPS=on`, så sessionscookien får attributten `Secure`.
