# 04: Opret et arrangement med billede

Type: implementation
Status: resolved
Blocked by: 02

## Hvad skal bygges

Administratoren kan oprette et arrangement fra oversigten, uploade et billede og se resultatet i festivalprogrammet, hvis arrangementet opfylder de eksisterende datoregler.

## Acceptkriterier

- [x] Formularen kræver titel, sted, starttid, eksisterende kategori og et gyldigt billede. Beskrivelse, sluttid, pris, aldersgrænse og eksisterende scene er valgfrie. Tom pris og nul kroner vises forskelligt i festivalprogrammet.
- [x] Serveren validerer obligatoriske værdier, datamodellens grænser, ikke-negativ pris med højst to decimaler og ikke-negativ aldersgrænse som heltal. Brug `Europe/Copenhagen`, kræv at en eventuel sluttid ligger efter starttid, og afvis ugyldige eller tvetydige tidspunkter ved skift mellem sommer- og vintertid. Et arrangement kan slutte dagen efter.
- [x] Formularen viser JPEG, PNG og WebP som tilladte formater samt grænsen på 5 MB pr. fil. Serveren kontrollerer indhold og størrelse. Upload får et unikt filnavn i vedvarende offentlig billedlagring uden PHP-afvikling, og databasen gemmer kun filnavnet i arrangementets eksisterende billedfelt.
- [x] Uautoriserede og ugyldige POST-forespørgsler afvises. Brug CSRF-beskyttelse, forberedte PDO-forespørgsler og HTML-escape ved visning. Ved valideringsfejl vises beskeder ved de relevante felter, og tekst og valg bevares. Formularen angiver, hvis billedfilen skal vælges igen.
- [x] Efter gemning vender administratoren tilbage til den samme søgning og det samme filter. For et aktuelt arrangement viser det offentlige kort og detaljevisningen det samme billede. Offentlig søgning, kategorifiltrering og datoregler virker fortsat uden login.
- [x] Dokumentér, hvordan de uploadede filer bevares i Docker, og verificér billedvisning efter genskabelse af containerne.

## Answer

Oversigten åbner oprettelsesformularen med den aktuelle søgning og det aktuelle filter. Ved gemning validerer serveren felter, lokale tidspunkter og billedet. Efter gemning vender administratoren tilbage til oversigten med en bekræftelse.

JPEG-, PNG- og WebP-billeder gemmes i Docker-volumenet event_uploads. Festivalprogrammet bruger samme billedfil på kortet og i detaljerne. README beskriver genskabelse af containerne.

Verificeret med PHP-lint og HTTP mod PHP og MySQL i et separat Docker Compose-projekt. Testene dækkede adgang, CSRF, feltfejl, datoregler, pris, billedformater, filstørrelse, søgning, filter og billedvisning efter genskabelse af containerne. Gyldige uploads omfattede også animeret WebP og en PNG på 6.000 × 4.500 pixels.

Kortet og detaljevisningen blev åbnet i Edge. Selve formularens upload og validering blev verificeret via HTTP. Ved valg af en fil over 5 MB viser formularens JavaScript en fejl inden afsendelse, så de øvrige felter bliver stående.
