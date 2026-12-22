# 04: Opret et arrangement med billede

Type: implementation
Status: ready-for-agent
Blocked by: 02

## Hvad skal bygges

Administratoren kan oprette et arrangement fra oversigten, uploade et billede og se resultatet i festivalprogrammet, hvis arrangementet opfylder de eksisterende datoregler.

## Acceptkriterier

- [ ] Formularen kræver titel, sted, starttid, eksisterende kategori og et gyldigt billede. Beskrivelse, sluttid, pris, aldersgrænse og eksisterende scene er valgfrie. Tom pris og nul kroner vises forskelligt i festivalprogrammet.
- [ ] Serveren validerer obligatoriske værdier, datamodellens grænser, ikke-negativ pris med højst to decimaler og ikke-negativ aldersgrænse som heltal. Brug `Europe/Copenhagen`, kræv at en eventuel sluttid ligger efter starttid, og afvis ugyldige eller tvetydige tidspunkter ved skift mellem sommer- og vintertid. Et arrangement kan slutte dagen efter.
- [ ] Formularen viser JPEG, PNG og WebP som tilladte formater samt grænsen på 5 MB pr. fil. Serveren kontrollerer indhold og størrelse. Upload får et unikt filnavn i vedvarende offentlig billedlagring uden PHP-afvikling, og databasen gemmer kun filnavnet i arrangementets eksisterende billedfelt.
- [ ] Uautoriserede og ugyldige POST-forespørgsler afvises. Brug CSRF-beskyttelse, forberedte PDO-forespørgsler og HTML-escape ved visning. Ved valideringsfejl vises beskeder ved de relevante felter, og tekst og valg bevares. Formularen angiver, hvis billedfilen skal vælges igen.
- [ ] Efter gemning vender administratoren tilbage til den samme søgning og det samme filter. For et aktuelt arrangement viser det offentlige kort og detaljevisningen det samme billede. Offentlig søgning, kategorifiltrering og datoregler virker fortsat uden login.
- [ ] Dokumentér, hvordan de uploadede filer bevares i Docker, og verificér billedvisning efter genskabelse af containerne.

