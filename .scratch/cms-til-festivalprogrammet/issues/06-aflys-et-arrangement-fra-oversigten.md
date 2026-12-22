# 06: Aflys et arrangement fra oversigten

Type: implementation
Status: ready-for-agent
Blocked by: 05

## Hvad skal bygges

Administratoren kan bekræfte en aflysning fra oversigten. Arrangementet og gæsternes eventuelle gemte henvisninger slettes, så arrangementet forsvinder fra festivalprogrammet.

## Acceptkriterier

- [ ] Handlingen **Slet** viser arrangementets titel og kræver en eksplicit bekræftelse. Sletning kræver en gyldig administratorsession og POST med CSRF-beskyttelse.
- [ ] Hvis arrangementet er ændret, siden bekræftelsen blev åbnet, genbruges konfliktkontrollen til at standse sletningen. Administratoren ser de aktuelle oplysninger og skal bekræfte igen.
- [ ] Arrangementet og alle dets gemte henvisninger slettes i én databasetransaktion. En fejl efterlader ingen delvis sletning. Verificér forløbet med et arrangement, der har mindst én gemt henvisning.
- [ ] Efter gennemført sletning ryddes kun billeder op, som CMS’et har uploadet, og som ingen andre arrangementer refererer til. Delte billedfiler kan fortsat vises på de øvrige arrangementer.
- [ ] Administratoren vender tilbage til den samme søgning og det samme filter. Arrangementet vises ikke længere i det offentlige festivalprogram, og gæstens søgning, kategorifilter og detaljevisning for andre arrangementer virker fortsat.
