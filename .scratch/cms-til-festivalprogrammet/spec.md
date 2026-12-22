# CMS til KULTURPULS’ festivalprogram

Status: ready-for-agent

## Problem

Når en kunstner kommer til, en spilletid ændres, eller et arrangement aflyses, er KULTURPULS’ medarbejdere afhængige af en udvikler for at opdatere festivalprogrammet. Medarbejderne har brug for at kunne holde programmet aktuelt via personlige administratorkonti. Gæsterne skal fortsat kunne bruge festivalprogrammet uden login.

## Løsning

KULTURPULS får en dansk administrationsside, hvor en administrator kan finde, oprette, redigere og slette arrangementer i den eksisterende database. Medarbejderne kan selv tilføje billeder. Et gemt arrangement vises straks i festivalprogrammet, hvis det opfylder de eksisterende datoregler. Den teknisk ansvarlige håndterer administratorkonti fra terminalen i PhpStorm i projektets Docker-miljø.

## Brugerhistorier

1. Som administrator vil jeg logge ind med min egen konto, så jeg kan arbejde i administrationen.
2. Som administrator vil jeg have samme rettigheder som mine kolleger, så alle kan holde festivalprogrammet aktuelt.
3. Som administrator vil jeg kunne logge ud fra alle administrationssider, så jeg kan lukke min adgang, når jeg er færdig.
4. Som administrator vil jeg blive logget ud automatisk, så en efterladt session ikke giver vedvarende adgang.
5. Som administrator vil jeg lande på oversigten over kommende og igangværende arrangementer, så jeg hurtigt kan finde det næste, der skal afholdes.
6. Som administrator vil jeg kunne se afsluttede arrangementer via et filter, så jeg kan finde en tidligere aktivitet.
7. Som administrator vil jeg kunne søge efter en del af en titel, så jeg kan finde et arrangement uden at kende hele titlen.
8. Som administrator vil jeg se titel, starttid, sted og kategori sammen med handlingerne på oversigten, så jeg kan skelne mellem arrangementer med lignende navne.
9. Som administrator vil jeg vende tilbage til den samme søgning og det samme filter efter en ændring, så jeg kan fortsætte mit arbejde.
10. Som administrator vil jeg kunne oprette et arrangement med titel, sted, starttid og kategori, så en ny aktivitet kan komme med i programmet.
11. Som administrator vil jeg kunne tilføje beskrivelse, sluttid, pris, aldersgrænse og scene, så gæsterne får de oplysninger, der er relevante.
12. Som administrator vil jeg vælge kategori og scene blandt de eksisterende værdier, så arrangementet bruger festivalens betegnelser.
13. Som administrator vil jeg kunne lade prisen stå tom eller angive 0 kr., så gæsterne kan skelne mellem en ukendt pris og gratis adgang.
14. Som administrator vil jeg kunne angive, at et arrangement slutter dagen efter, så arrangementer over midnat vises korrekt.
15. Som administrator vil jeg have en konkret besked, hvis et klokkeslæt er tvetydigt eller ikke findes ved skift mellem sommer- og vintertid, så jeg kan vælge et entydigt tidspunkt.
16. Som administrator vil jeg kunne uploade et billede ved oprettelse og beholde eller udskifte billedet ved redigering, så jeg kan gøre et arrangement klar uden udviklerhjælp.
17. Som administrator vil jeg se tilladte billedformater og maksimal filstørrelse i formularen, så jeg kan vælge en fil, systemet kan modtage.
18. Som administrator vil jeg have besked, hvis et eksisterende arrangements billedfil mangler, så jeg kan uploade et nyt billede, når jeg redigerer arrangementet.
19. Som administrator vil jeg se valideringsfejl ved de relevante felter og bevare mine indtastede værdier, så jeg kan rette fejl uden at udfylde formularen igen.
20. Som administrator vil jeg kunne ændre en spilletid og se resultatet i festivalprogrammet med det samme, så gæsterne får den aktuelle information.
21. Som administrator vil jeg se mine indtastninger og kollegaens gemte version, hvis vi redigerer samtidig, så jeg kan overføre mine rettelser uden at overskrive kollegaens arbejde.
22. Som administrator vil jeg se arrangementets titel og bekræfte en aflysning, så jeg kan kontrollere, at jeg sletter det rigtige arrangement.
23. Som administrator vil jeg se de nye oplysninger og bekræfte igen, hvis arrangementet ændres, mens jeg er ved at aflyse det, så jeg tager stilling ud fra de aktuelle oplysninger.
24. Som gæst vil jeg kunne åbne festivalprogrammet uden login, så jeg kan planlægge mit besøg.
25. Som gæst vil jeg fortsat kunne søge, filtrere og se detaljer i det kendte design, så jeg kan finde arrangementer på samme måde som før.
26. Som gæst vil jeg se nye arrangementer og opdaterede tider og slippe for at se aflyste arrangementer, så jeg kan planlægge efter det aktuelle program.
27. Som gæst vil jeg fortsat se billedet på andre arrangementer, der deler en billedfil, så en ændring af ét arrangement ikke fjerner deres billede.
28. Som teknisk ansvarlig vil jeg kunne tilføje administratortabellen til en eksisterende database, så jeg bevarer festivalens data.
29. Som teknisk ansvarlig vil jeg have tabellen oprettet ved en frisk Docker-installation, så jeg kan komme i gang med at oprette en administrator.
30. Som teknisk ansvarlig vil jeg kunne oprette og nulstille en konto med skjult adgangskodeindtastning, så adgangskoden forbliver fortrolig under indtastningen.
31. Som teknisk ansvarlig vil jeg kunne fjerne en konto, så en medarbejder, der stopper, mister sin adgang med det samme.
32. Som teknisk ansvarlig vil jeg have kommandoerne og betingelserne for Docker-miljøet dokumenteret, så jeg kan udføre opgaverne fra terminalen i PhpStorm.
33. Som teknisk ansvarlig vil jeg have uploadede billeder bevaret, når containerne genskabes, så arrangementerne fortsat vises med deres billeder.

## Implementeringsbeslutninger

### Adgang og konti

- Administrationen åbnes direkte på `/admin/`. Brug det eksisterende PHP- og MySQL-miljø og genbrug PDO-forbindelsen. Bevar den offentlige navigation.
- Tabellen `admin_users` har præcis tre felter. `id` er en auto-increment-primærnøgle. `username` er obligatorisk og unikt uden skelnen mellem store og små bogstaver. `password_hash` er obligatorisk. Alle administratorer har samme rettigheder.
- Et lokalt PHP-script uden for Apache-dokumentroden håndterer oprettelse, nulstilling og fjernelse af konti. Scriptet køres interaktivt i PHP-containeren fra PhpStorm-terminalen. Ved oprettelse og nulstilling indtastes adgangskoden to gange med skjult indtastning. Kræv mindst 10 tegn, tillad mellemrum, og bevar hele adgangskoden ved hashing og kontrol. Brug `password_hash()` ved oprettelse og nulstilling og `password_verify()` ved login.
- Brug en serverstyret session med nyt sessions-id efter login. Sessionen udløber efter 30 minutters inaktivitet eller senest efter 8 timer. Vis **Log ud** på alle beskyttede sider. Log ud afslutter den aktuelle session, mens nulstilling og fjernelse af en konto gør alle kontoens aktive sessioner ugyldige.
- Kontrollér session og kontoadgang på serveren for hver beskyttet side og handling. Udfør dataændringer og logout via POST med CSRF-beskyttelse. Brug én generisk fejlbesked ved ugyldigt login og begræns gentagne loginforsøg. Brug forberedte PDO-forespørgsler til brugerinput og HTML-escape dynamiske tekstværdier. Kræv HTTPS ved drift over nettet.

### Oversigt og redigering

- Vis kommende og igangværende arrangementer som standard med tidligste starttid først. Vis afsluttede arrangementer via et filter med seneste først. Tilbyd søgning i titel. Vis titel, starttid, sted, kategori samt **Rediger** og **Slet**. Bevar søgning og filter, når administratoren vender tilbage efter en ændring.
- Kræv titel, sted, starttid, en eksisterende kategori og et gyldigt billede ved gemning. Beskrivelse, sluttid, pris, aldersgrænse og scene er valgfrie. Brug eksisterende kategorier og scener som valgmuligheder. Gem tomme valgfrie værdier som manglende værdier, og behold forskellen mellem en tom pris og 0 kr.
- Validér alle værdier på serveren, herunder længder og talformater efter datamodellen. En pris skal være ikke-negativ med højst to decimaler. En aldersgrænse skal være et ikke-negativt heltal. Brug `Europe/Copenhagen`. En eventuel sluttid skal ligge efter starttidspunktet, også når arrangementet slutter efter midnat. Afvis ugyldige eller tvetydige lokale tidspunkter ved skift mellem sommer- og vintertid og bed om et entydigt tidspunkt.
- Vis feltfejl, og behold de indtastede værdier ved valideringsfejl. Hvis en ny billedfil skal vælges igen efter en fejl, skal formularen gøre det tydeligt.
- Afvis en gemning, hvis arrangementet er ændret, siden administratoren åbnede formularen. Vis den aktuelle version sammen med administratorens indtastede oplysninger, så ændringerne kan overføres. Kontrollér også ved sletning. Hvis arrangementet er ændret, vis de aktuelle oplysninger og kræv en ny bekræftelse.
- En aflysning sletter arrangementet permanent. Vis titlen ved bekræftelse. Slet eventuelle tilhørende rækker for gemte arrangementer og selve arrangementet i samme databasetransaktion. En fejl må ikke efterlade en delvis sletning.

### Billeder og offentlig visning

- Accepter nye billeder som JPEG, PNG eller WebP på højst 5 MB og 32 megapixel, med højst 16.000 pixel på hver led. Vis formater og grænser i formularen. Kontrollér på serveren, at den uploadede fil er et gyldigt billede i et tilladt format. Giv en særskilt feltfejl, hvis et billede overskrider behandlingsgrænsen under afkodning. Giv nye uploads unikke filnavne.
- Gem billedfiler under den offentlige dokumentrod i dedikeret, vedvarende billedlagring uden PHP-afvikling. Gem kun filnavnet i arrangementets eksisterende billedfelt. Ved redigering genbruges en eksisterende gyldig billedfil automatisk. Hvis den mangler, kræves en ny upload ved gemning.
- Ryd kun op i CMS’ets egne uploads. Fjern først en tidligere upload, efter at ændringen eller sletningen er gennemført, og kun når ingen arrangementer længere refererer til filen. Sørg for, at et mislykket forsøg ikke efterlader et arrangement med reference til en fil, der mangler.
- Gemte ændringer slår igennem efter festivalprogrammets nuværende datoregler. Bevar den offentlige adgang, designet, fritekstsøgningen, kategorifiltreringen, arrangementskortene og detaljevisningen. Vis det samme billede på kortet og i detaljerne. Brug det eksisterende KULTURPULS-udtryk i administrationen, herunder Montserrat, farver og knapstil. Gør oversigt, formularer og statusbeskeder tydelige på både mobil og desktop.

### Database og dokumentation

- Giv eksisterende databaser en migration, der kan gentages og kun tilføjer `admin_users`. Sørg for, at en frisk Docker-installation opretter samme tabel automatisk. Bevar eksisterende data, tabeller og relationer ved opgraderingen.
- Dokumentér den konkrete migrationskommando og de interaktive Docker-kommandoer til at oprette, nulstille og fjerne en konto fra PhpStorm-terminalen. Beskriv frisk installation, vedvarende billedlagring ved genskabelse af containere og HTTPS ved drift over nettet.

## Testbeslutninger

- Brug de to aftalte indgange, browseren mod PHP og MySQL samt terminalen i PhpStorm. Kontrollér observerbar adfærd via sider, kommandoer og den tilstand, brugeren kan verificere. Hold testen uafhængig af interne PHP-funktioner og forespørgslernes opbygning.
- Genbrug kendte datamønstre fra den eksisterende festivalprogramspecifikation og testdataene til kommende, igangværende og afsluttede arrangementer, priser og billeder. Testdataene indeholder også gæsters gemte arrangementer og billeder, der deles mellem flere arrangementer. Repoet har ingen eksisterende automatiseret testpakke at bygge videre på.
- Test i browseren med to forskellige administratorkonti og en gæst. Kontrollér gyldigt og ugyldigt login, begrænsning af loginforsøg, logout, sessionens udløb og afvisning af uautoriserede sider og ændringer. Kontrollér også, at en ændrende forespørgsel uden gyldig CSRF-beskyttelse afvises.
- Brug oversigtens søgning og filtre, opret et arrangement, kontrollér det i det offentlige program, redigér det, og aflys det efter bekræftelse. Brug et arrangement med en gemt henvisning til at kontrollere, at aflysning også fjerner henvisningen. Kontrollér validering af obligatoriske felter, valgfri pris, datogrænser, lokale klokkeslæt og bevarelse af indtastning efter fejl.
- Test upload af gyldige, for store og ugyldige filer. Kontrollér, at upload og udskiftning vises på kortet og i detaljerne, at et delt eksisterende billede stadig vises på de øvrige arrangementer, og at et billede uploadet via CMS’et overlever genskabelse af containerne.
- Redigér samme arrangement i to administratorsessioner. Kontrollér, at den sidst ankomne gemning afvises, at indtastningen og den aktuelle version vises, og at en forældet slettebekræftelse skal gentages.
- Åbn festivalprogrammet som gæst. Kontrollér den offentlige søgning, kategorifiltrering, detaljevisning, billedvisning og datoregler. Sammenlign centralt layout og visuelt udtryk med den eksisterende side.
- Kør migrationen to gange på en eksisterende testdatabase, og kontrollér det aftalte skema samt bevarelse af eksisterende rækker. Afprøv også frisk installation i et separat testmiljø.
- Opret, nulstil og fjern en konto via de dokumenterede terminalkommandoer. Kontrollér skjult indtastning, minimumslængden på 10 tegn, unikke brugernavne på tværs af store og små bogstaver og login med den nye adgangskode. Kontrollér i browseren, at nulstilling og fjernelse afslutter kontoens aktive sessioner.

## Uden for omfang

- Brugeradministration i browseren, særskilte administratorroller og gæstekonti.
- Kladder, særskilt publiceringsflow, synlig aflysningsstatus og gendannelse af slettede arrangementer.
- Administration af kategorier og scener samt nye funktioner til gæsters gemte arrangementer.
- Ændringer af det offentlige designs udtryk og funktioner samt opsætning af et produktionsmiljø.

## Yderligere noter

- Den lokale Docker-opsætning er leverancens testmiljø. Den eksisterende MySQL-installation bruger et vedvarende volumen, og den nuværende offentlige dokumentrod er monteret skrivebeskyttet. Den særskilte migration og den vedvarende billedlagring skal derfor være brugbare både ved opgradering og ved frisk installation.
- Begreberne administrator, aflysning, arrangement, kategori, festivalprogram og igangværende arrangement følger projektets ordliste.
