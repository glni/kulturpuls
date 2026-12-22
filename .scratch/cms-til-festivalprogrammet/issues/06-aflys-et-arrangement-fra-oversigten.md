# 06: Aflys et arrangement fra oversigten

Type: implementation
Status: resolved
Blocked by: 05

## Hvad skal bygges

Administratoren kan bekræfte en aflysning fra oversigten. Arrangementet og gæsternes eventuelle gemte henvisninger slettes, så arrangementet forsvinder fra festivalprogrammet.

## Acceptkriterier

- [x] Handlingen **Slet** viser arrangementets titel og kræver en eksplicit bekræftelse. Sletning kræver en gyldig administratorsession og POST med CSRF-beskyttelse.
- [x] Hvis arrangementet er ændret, siden bekræftelsen blev åbnet, genbruges konfliktkontrollen til at standse sletningen. Administratoren ser de aktuelle oplysninger og skal bekræfte igen.
- [x] Arrangementet og alle dets gemte henvisninger slettes i én databasetransaktion. En fejl efterlader ingen delvis sletning. Verificér forløbet med et arrangement, der har mindst én gemt henvisning.
- [x] Efter gennemført sletning ryddes kun billeder op, som CMS’et har uploadet, og som ingen andre arrangementer refererer til. Delte billedfiler kan fortsat vises på de øvrige arrangementer.
- [x] Administratoren vender tilbage til den samme søgning og det samme filter. Arrangementet vises ikke længere i det offentlige festivalprogram, og gæstens søgning, kategorifilter og detaljevisning for andre arrangementer virker fortsat.

## Answer

**Slet** åbner en bekræftelsesside med arrangementets titel og oplysninger. Ved bekræftelse låser MySQL arrangementsrækken og kontrollerer versionen. Hvis en kollega har gemt en nyere version, vises den til ny bekræftelse.

Arrangementet og dets gemte henvisninger slettes i samme transaktion. Efter gennemført sletning ryddes en eventuel ubrugt CMS-upload op, og administratoren vender tilbage til sin søgning og sit filter.

HTTP-test mod PHP og MySQL i Docker dækkede adgang, CSRF, konflikt mellem to administratorer, rollback med en gemt henvisning, genbrug af søgning og filter, oprydning af en ubrugt upload og bevarelse af delte og medfølgende billeder. Som gæst i IDE-browseren blev kategorien Film valgt, søgningen indsnævret til Kortfilm, og detaljevisningen åbnet fra det tilbageværende resultat.
