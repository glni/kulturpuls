# Vis, søg og filtrér arrangementer i KULTURPULS

Status: ready-for-agent

## Problem

KULTURPULS viser en prototype med håndskrevne arrangementer, og søgefeltet og kategoriknapperne er deaktiveret. En gæst kan derfor ikke bruge festivalprogrammet til at finde de aktuelle arrangementer, der er registreret i databasen.

Prototypens arrangementskort har billeder. Databaseskemaet har endnu ingen understøttelse af lagring af billeder til arrangementerne.

## Løsning

Festivalprogrammet viser kommende og igangværende arrangementer fra MySQL med det tidligste starttidspunkt først. Gæsten kan søge i titel, beskrivelse og sted og afgrænse resultaterne med én kategori. URL’en gemmer de valgte kriterier, så gæsten kan dele eller genåbne et udsnit af programmet. Hvert arrangement vises med sine oplysninger fra databasen og med det samme billede på kortet og i detaljedialogen.

## Brugerhistorier

1. Som gæst vil jeg se arrangementerne fra databasen, så jeg kan stole på, at programmet viser det registrerede udvalg.
2. Som gæst vil jeg se kommende arrangementer, så jeg kan planlægge mit besøg.
3. Som gæst vil jeg også se arrangementer, der er i gang, så jeg kan finde noget at deltage i nu.
4. Som gæst vil jeg have afsluttede arrangementer udeladt, så jeg kan koncentrere mig om aktuelle muligheder.
5. Som gæst vil jeg se et arrangement frem til dets angivne sluttid, også efter midnat, så programmet viser det, så længe det foregår.
6. Som gæst vil jeg kunne finde et arrangement uden sluttid resten af startdagen, så det stadig er synligt, efter det er begyndt.
7. Som gæst vil jeg se det tidligste arrangement først, så jeg hurtigt kan overskue, hvad der sker næste gang.
8. Som gæst vil jeg se alle kategorier fra databasen, også dem uden aktuelle arrangementer, så jeg kan se det samlede kategoriudvalg.
9. Som gæst vil jeg vælge én kategori, så jeg kan fokusere på en bestemt type arrangement.
10. Som gæst vil jeg vælge “Alle”, så jeg igen kan se resultater på tværs af kategorier.
11. Som gæst vil jeg søge i titler, så jeg kan finde et arrangement, jeg kender navnet på.
12. Som gæst vil jeg søge i beskrivelser, så jeg kan finde arrangementer ud fra deres indhold.
13. Som gæst vil jeg søge efter et sted, så jeg kan finde arrangementer dér, hvor jeg vil hen.
14. Som gæst vil jeg søge efter en del af et ord, så jeg kan finde et arrangement med den del af ordet, jeg husker.
15. Som gæst vil jeg kunne indtaste en frase, så jeg kan søge efter ordene i den rækkefølge, jeg skrev dem.
16. Som gæst vil jeg få de samme træffere med store og små bogstaver, så jeg kan søge uden at kende den præcise stavemåde med versaler.
17. Som gæst vil jeg kombinere fritekst og kategori, så jeg kan indsnævre mit valg.
18. Som gæst vil jeg kunne skifte kategori med min søgetekst i behold, så jeg kan se, hvilke andre kategorier der har træffere.
19. Som gæst vil jeg kunne sende søgningen med Enter eller en Søg-knap, så jeg kan bruge den med tastatur og berøring.
20. Som gæst vil jeg kunne kopiere eller genåbne URL’en med søgning og kategori, så jeg kan dele eller vende tilbage til de samme kriterier.
21. Som gæst vil jeg have besked, når mine valg giver nul træffere, og kunne rydde begge valg, så jeg hurtigt kan komme tilbage til hele programmet.
22. Som gæst vil jeg have en særskilt besked, når programmet er tomt, så jeg ved, at der ingen aktuelle arrangementer er.
23. Som gæst vil jeg se start, sted og pris på kortet, så jeg kan sammenligne arrangementer i oversigten.
24. Som gæst vil jeg åbne en detaljedialog fra kortet, så jeg kan læse mere inden for festivalprogrammet.
25. Som gæst vil jeg se beskrivelse, scene, aldersgrænse og sluttid, hvor oplysningerne er angivet, så jeg kan vurdere, om arrangementet passer til mig.
26. Som gæst vil jeg kunne skelne mellem “Gratis” og “Pris ikke oplyst”, så jeg ved, om jeg skal regne med en mulig udgift.
27. Som gæst vil jeg se arrangementets billede på kortet og i detaljedialogen, så jeg kan genkende arrangementet begge steder.

## Implementeringsbeslutninger

- Den eksisterende PHP-side henter arrangementer og kategorier fra MySQL via den lokale Compose-opsætning. Kategorien er obligatorisk på et arrangement, mens scene og andre valgfrie oplysninger kan mangle.
- Gem billedfilen i public/assets og gem billedets filnavn på arrangementet i MySQL. Hvert arrangement i festivalprogrammet skal have et billede. Tilføj billeder til de eksisterende arrangementer, så deres kort fortsat kan vises.
- Programmet medtager kommende og igangværende arrangementer og sorterer efter starttid stigende. Et arrangement med en sluttid udgår ved den angivne sluttid. Et arrangement uden sluttid udgår ved begyndelsen af dagen efter sin startdato. Brug festivalens lokale dato og tid konsekvent ved sammenligning og visning.
- Kategorivalgene afspejler alle rækker i kategoritabellen, også under en søgning og ved nul træffere. “Alle” fjerner kategoriafgrænsningen og bevarer søgeteksten.
- Søgning og kategorivalg fungerer gennem en almindelig GET-formular uden JavaScript. Søgning med Enter eller Søg bevarer kategorivalget. Åbning af en URL med kriterier genskaber feltets værdi, kategorivalget og de tilsvarende resultater.
- Søgningen matcher indtastningen som en sammenhængende tekststreng i mindst ét af felterne titel, beskrivelse eller sted. Match kan ligge midt i et ord og er uafhængigt af store og små bogstaver. En tom søgning giver ingen tekstafgrænsning. Kategori og tekst skal begge matche, hvis begge kriterier er aktive.
- Bevar arrangementskortene og den tilhørende detaljedialog. Vis arrangementets billedfil fra public/assets begge steder ved hjælp af det gemte filnavn. Vis start, sted og pris på kortet og i dialogen. Vis beskrivelse i dialogen, når den findes, og tilføj scene, aldersgrænse og sluttid, når de er angivet. Vis 0 kr. som “Gratis” og en manglende pris som “Pris ikke oplyst”.
- Vis “Ingen arrangementer matcher din søgning eller kategori”, når der er aktuelle arrangementer, men valgene giver nul træffere. Vis et link, der rydder begge kriterier. Vis “Der er ingen kommende eller igangværende arrangementer lige nu”, når selve programmet er tomt.

## Testbeslutninger

- Test den eksisterende festivalprogramside i browseren mod lokal MySQL. Den ene indgang dækker datahentning, rendering, formular, URL’er og detaljedialoger. Kontrollér synlige resultater og brugerhandlinger uden at binde testen til forespørgslernes opbygning eller PHP-funktionernes navne.
- Brug kendte rækker for et kommende, et afsluttet og et igangværende arrangement, et arrangement tæt på sin sluttid efter midnat samt et arrangement uden sluttid i dag og i går. Kontrollér optagelse, udeladelse og rækkefølge.
- Kontrollér træffere i hvert søgefelt, dele af ord, forskellig brug af store og små bogstaver og en frase. Afprøv en kombination af tekst og kategori, skift mellem kategorier og “Alle”, og genåbn den resulterende URL.
- Kontrollér to tomme tilstande uafhængigt. Bekræft, at gæsten fra nul træffere kan rydde sine valg, og at kategorier uden aktuelle arrangementer stadig står på listen.
- Brug mindst to arrangementer med forskellige billedfiler i public/assets og de tilsvarende filnavne i MySQL. Kontrollér i browseren, at hvert kort viser det rigtige billede, og at den tilhørende detaljedialog viser det samme billede efter søgning eller filtrering.
- Åbn en detaljedialog fra et filtreret kort. Kontrollér tilhørende titel og oplysninger, scene hvor relevant, felter der kan mangle og forskellen på gratis og ukendt pris.
- Repoets SQL-testdata giver mønstre for fortidige og kommende arrangementer, kategorier og gratis adgang. Datoerne beregnes ved import, så kontrollér datagrundlaget før testen. Repoet har ingen eksisterende automatiseret testpakke at bygge videre på.

## Uden for omfang

- Administration, oprettelse og redigering af arrangementer og kategorier.
- Historisk arkiv, flere samtidige kategorivalg og søgning, der opdaterer ved hvert tastetryk.
- En brugerflade til at uploade, udskifte eller slette billeder. Lagring, indlæsning og visning af billeder indgår i opgaven.
- Gæstekonti, gemte arrangementer, tilmelding og billetkøb.

## Yderligere noter

Prototypens håndskrevne arrangementer, billeder og kategorier er eksempler. Prototypens billeder kan genbruges, hvor de passer til de faktiske arrangementer. Testdataene skal indeholde billeder til de arrangementer, der vises. Det indlæste indhold skal afspejle de faktiske rækker i databasen. Begreberne arrangement, kategori, festivalprogram og igangværende arrangement følger projektets ordliste.
