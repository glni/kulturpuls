<!doctype html>
<html lang="da">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>KULTURPULS – Festivalprogram</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="page">
        <header class="site-header">
            <p class="brand">
                <picture>
                    <source media="(min-width: 68rem)" srcset="assets/puls-desktop.svg" width="69" height="37">
                    <img src="assets/puls.svg" alt="" width="51" height="27">
                </picture>
                KULTURPULS
            </p>
            <h1>Festivalprogram</h1>
        </header>

        <main>
            <div class="program-controls">
                <div class="categories" role="group" aria-label="Kategorier">
                    <button type="button" aria-pressed="true" disabled>
                        <picture>
                            <source media="(min-width: 68rem)" srcset="assets/alle-desktop.svg" width="18" height="18">
                            <img src="assets/alle.svg" alt="" width="16" height="16">
                        </picture>
                        Alle
                    </button>
                    <button type="button" disabled>
                        <picture>
                            <source media="(min-width: 68rem)" srcset="assets/musik-desktop.svg" width="18" height="18">
                            <img src="assets/musik.svg" alt="" width="16" height="16">
                        </picture>
                        Musik
                    </button>
                    <button type="button" disabled>
                        <picture>
                            <source media="(min-width: 68rem)" srcset="assets/workshop-desktop.svg" width="18" height="18">
                            <img src="assets/workshop.svg" alt="" width="16" height="16">
                        </picture>
                        Workshop
                    </button>
                    <button type="button" disabled>
                        <picture>
                            <source media="(min-width: 68rem)" srcset="assets/faellesskab-desktop.svg" width="18" height="18">
                            <img src="assets/faellesskab.svg" alt="" width="16" height="16">
                        </picture>
                        Fællesskab
                    </button>
                    <button type="button" disabled>
                        <picture>
                            <source media="(min-width: 68rem)" srcset="assets/mad-desktop.svg" width="18" height="18">
                            <img src="assets/mad.svg" alt="" width="16" height="16">
                        </picture>
                        Mad
                    </button>
                </div>
                <label class="program-search">
                    <img src="assets/soeg.svg" alt="" width="19" height="19">
                    <input type="search" aria-label="Søg i programmet" placeholder="Søg i programmet" disabled>
                </label>
            </div>

            <div class="program-grid">
                <article class="event-card">
                    <div class="event-photo">
                        <img class="event-image" src="assets/fredagsjazz.png" alt="">
                        <span class="event-category">Musik</span>
                    </div>
                    <div class="card-intro">
                        <h2 class="card-title">
                            <button type="button" commandfor="fredagsjazz" command="show-modal" aria-haspopup="dialog">
                                Fredagsjazz
                                <picture class="card-arrow">
                                    <source media="(min-width: 68rem)" srcset="assets/pil-desktop.svg" width="31" height="31">
                                    <img src="assets/pil.svg" alt="" width="26" height="26">
                                </picture>
                            </button>
                        </h2>
                        <p>Livejazz med en lokal trio.</p>
                    </div>
                    <ul class="event-meta" role="list" aria-label="Tid, sted og pris">
                        <li>
                            <picture>
                                <source media="(min-width: 68rem)" srcset="assets/kalender-desktop.svg" width="18" height="18">
                                <img src="assets/kalender.svg" alt="" width="16" height="16">
                            </picture>
                            <span><time datetime="11-13">13. nov.</time> kl. <time datetime="20:00">20.00</time></span>
                        </li>
                        <li>
                            <picture>
                                <source media="(min-width: 68rem)" srcset="assets/sted-desktop.svg" width="18" height="18">
                                <img src="assets/sted.svg" alt="" width="16" height="16">
                            </picture>
                            <span>Hovedscenen</span>
                        </li>
                        <li>
                            <picture>
                                <source media="(min-width: 68rem)" srcset="assets/pris-desktop.svg" width="18" height="18">
                                <img src="assets/pris.svg" alt="" width="16" height="16">
                            </picture>
                            <strong>125 kr.</strong>
                        </li>
                    </ul>
                </article>

                <article class="event-card">
                    <div class="event-photo">
                        <img class="event-image" src="assets/keramikvaerksted.png" alt="">
                        <span class="event-category">Workshop</span>
                    </div>
                    <div class="card-intro">
                        <h2 class="card-title">
                            <button type="button" commandfor="keramikvaerksted" command="show-modal" aria-haspopup="dialog">
                                Keramikværksted
                                <picture class="card-arrow">
                                    <source media="(min-width: 68rem)" srcset="assets/pil-desktop.svg" width="31" height="31">
                                    <img src="assets/pil.svg" alt="" width="26" height="26">
                                </picture>
                            </button>
                        </h2>
                        <p>Form din egen skål i ler.</p>
                    </div>
                    <ul class="event-meta" role="list" aria-label="Tid, sted og pris">
                        <li>
                            <picture>
                                <source media="(min-width: 68rem)" srcset="assets/kalender-desktop.svg" width="18" height="18">
                                <img src="assets/kalender.svg" alt="" width="16" height="16">
                            </picture>
                            <span><time datetime="11-14">14. nov.</time> kl. <time datetime="13:00">13.00</time></span>
                        </li>
                        <li>
                            <picture>
                                <source media="(min-width: 68rem)" srcset="assets/sted-desktop.svg" width="18" height="18">
                                <img src="assets/sted.svg" alt="" width="16" height="16">
                            </picture>
                            <span>Værkstedet</span>
                        </li>
                        <li>
                            <picture>
                                <source media="(min-width: 68rem)" srcset="assets/pris-desktop.svg" width="18" height="18">
                                <img src="assets/pris.svg" alt="" width="16" height="16">
                            </picture>
                            <strong>75 kr.</strong>
                        </li>
                    </ul>
                </article>

                <article class="event-card">
                    <div class="event-photo">
                        <img class="event-image" src="assets/quiz-og-hygge.png" alt="">
                        <span class="event-category">Fællesskab</span>
                    </div>
                    <div class="card-intro">
                        <h2 class="card-title">
                            <button type="button" commandfor="quiz-og-hygge" command="show-modal" aria-haspopup="dialog">
                                Quiz &amp; hygge
                                <picture class="card-arrow">
                                    <source media="(min-width: 68rem)" srcset="assets/pil-desktop.svg" width="31" height="31">
                                    <img src="assets/pil.svg" alt="" width="26" height="26">
                                </picture>
                            </button>
                        </h2>
                        <p>Quiz med spørgsmål om kultur.</p>
                    </div>
                    <ul class="event-meta" role="list" aria-label="Tid, sted og pris">
                        <li>
                            <picture>
                                <source media="(min-width: 68rem)" srcset="assets/kalender-desktop.svg" width="18" height="18">
                                <img src="assets/kalender.svg" alt="" width="16" height="16">
                            </picture>
                            <span><time datetime="11-14">14. nov.</time> kl. <time datetime="19:00">19.00</time></span>
                        </li>
                        <li>
                            <picture>
                                <source media="(min-width: 68rem)" srcset="assets/sted-desktop.svg" width="18" height="18">
                                <img src="assets/sted.svg" alt="" width="16" height="16">
                            </picture>
                            <span>Caféen</span>
                        </li>
                        <li>
                            <picture>
                                <source media="(min-width: 68rem)" srcset="assets/pris-desktop.svg" width="18" height="18">
                                <img src="assets/pris.svg" alt="" width="16" height="16">
                            </picture>
                            <strong>Gratis</strong>
                        </li>
                    </ul>
                </article>

                <article class="event-card">
                    <div class="event-photo">
                        <img class="event-image" src="assets/street-food-market.png" alt="">
                        <span class="event-category">Mad</span>
                    </div>
                    <div class="card-intro">
                        <h2 class="card-title">
                            <button type="button" commandfor="street-food-market" command="show-modal" aria-haspopup="dialog">
                                Street Food Market
                                <picture class="card-arrow">
                                    <source media="(min-width: 68rem)" srcset="assets/pil-desktop.svg" width="31" height="31">
                                    <img src="assets/pil.svg" alt="" width="26" height="26">
                                </picture>
                            </button>
                        </h2>
                        <p>Smag mad fra lokale køkkener.</p>
                    </div>
                    <ul class="event-meta" role="list" aria-label="Tid, sted og pris">
                        <li>
                            <picture>
                                <source media="(min-width: 68rem)" srcset="assets/kalender-desktop.svg" width="18" height="18">
                                <img src="assets/kalender.svg" alt="" width="16" height="16">
                            </picture>
                            <span><time datetime="11-15">15. nov.</time> kl. <time datetime="12:00">12.00</time></span>
                        </li>
                        <li>
                            <picture>
                                <source media="(min-width: 68rem)" srcset="assets/sted-desktop.svg" width="18" height="18">
                                <img src="assets/sted.svg" alt="" width="16" height="16">
                            </picture>
                            <span>Gården</span>
                        </li>
                        <li>
                            <picture>
                                <source media="(min-width: 68rem)" srcset="assets/pris-desktop.svg" width="18" height="18">
                                <img src="assets/pris.svg" alt="" width="16" height="16">
                            </picture>
                            <strong>Gratis</strong>
                        </li>
                    </ul>
                </article>

                <article class="event-card">
                    <div class="event-photo">
                        <img class="event-image" src="assets/elektronisk-aften.png" alt="">
                        <span class="event-category">Musik</span>
                    </div>
                    <div class="card-intro">
                        <h2 class="card-title">
                            <button type="button" commandfor="elektronisk-aften" command="show-modal" aria-haspopup="dialog">
                                Elektronisk aften
                                <picture class="card-arrow">
                                    <source media="(min-width: 68rem)" srcset="assets/pil-desktop.svg" width="31" height="31">
                                    <img src="assets/pil.svg" alt="" width="26" height="26">
                                </picture>
                            </button>
                        </h2>
                        <p>Elektronisk musik med lokale DJs.</p>
                    </div>
                    <ul class="event-meta" role="list" aria-label="Tid, sted og pris">
                        <li>
                            <picture>
                                <source media="(min-width: 68rem)" srcset="assets/kalender-desktop.svg" width="18" height="18">
                                <img src="assets/kalender.svg" alt="" width="16" height="16">
                            </picture>
                            <span><time datetime="11-20">20. nov.</time> kl. <time datetime="21:00">21.00</time></span>
                        </li>
                        <li>
                            <picture>
                                <source media="(min-width: 68rem)" srcset="assets/sted-desktop.svg" width="18" height="18">
                                <img src="assets/sted.svg" alt="" width="16" height="16">
                            </picture>
                            <span>Hovedscenen</span>
                        </li>
                        <li>
                            <picture>
                                <source media="(min-width: 68rem)" srcset="assets/pris-desktop.svg" width="18" height="18">
                                <img src="assets/pris.svg" alt="" width="16" height="16">
                            </picture>
                            <strong>150 kr.</strong>
                        </li>
                    </ul>
                </article>

                <article class="event-card">
                    <div class="event-photo">
                        <img class="event-image" src="assets/fotowalk.png" alt="">
                        <span class="event-category">Workshop</span>
                    </div>
                    <div class="card-intro">
                        <h2 class="card-title">
                            <button type="button" commandfor="fotowalk" command="show-modal" aria-haspopup="dialog">
                                Fotowalk
                                <picture class="card-arrow">
                                    <source media="(min-width: 68rem)" srcset="assets/pil-desktop.svg" width="31" height="31">
                                    <img src="assets/pil.svg" alt="" width="26" height="26">
                                </picture>
                            </button>
                        </h2>
                        <p>Gå på jagt efter motiver i byen.</p>
                    </div>
                    <ul class="event-meta" role="list" aria-label="Tid, sted og pris">
                        <li>
                            <picture>
                                <source media="(min-width: 68rem)" srcset="assets/kalender-desktop.svg" width="18" height="18">
                                <img src="assets/kalender.svg" alt="" width="16" height="16">
                            </picture>
                            <span><time datetime="11-21">21. nov.</time> kl. <time datetime="10:00">10.00</time></span>
                        </li>
                        <li>
                            <picture>
                                <source media="(min-width: 68rem)" srcset="assets/sted-desktop.svg" width="18" height="18">
                                <img src="assets/sted.svg" alt="" width="16" height="16">
                            </picture>
                            <span>Mødestedet</span>
                        </li>
                        <li>
                            <picture>
                                <source media="(min-width: 68rem)" srcset="assets/pris-desktop.svg" width="18" height="18">
                                <img src="assets/pris.svg" alt="" width="16" height="16">
                            </picture>
                            <strong>50 kr.</strong>
                        </li>
                    </ul>
                </article>
            </div>
        </main>
    </div>

    <dialog id="fredagsjazz" class="event-dialog" aria-labelledby="fredagsjazz-titel">
        <div class="event-photo">
            <img class="event-image" src="assets/fredagsjazz.png" alt="">
            <span class="event-category">Musik</span>
            <button type="button" class="dialog-close" commandfor="fredagsjazz" command="close" aria-label="Luk detaljevisning" autofocus>
                <img src="assets/luk.svg" alt="" width="24" height="24">
            </button>
        </div>
        <div class="dialog-content">
            <h2 id="fredagsjazz-titel">Fredagsjazz</h2>
            <ul class="event-meta" role="list" aria-label="Tid, sted og pris">
                <li>
                    <img src="assets/kalender-detalje.svg" alt="" width="20" height="20">
                    <span><time datetime="11-13">Fredag 13. november</time> kl. <time datetime="20:00">20.00</time></span>
                </li>
                <li>
                    <img src="assets/sted-detalje.svg" alt="" width="20" height="20">
                    <span>Hovedscenen</span>
                </li>
                <li>
                    <img src="assets/pris-detalje.svg" alt="" width="20" height="20">
                    <strong>125 kr.</strong>
                </li>
            </ul>
            <p class="event-description">En lokal trio åbner festivalen med saxofon, kontrabas og trommer. Musikken spænder fra stille ballader til swing, og undervejs giver musikerne plads til hinandens soloer.</p>
        </div>
    </dialog>

    <dialog id="keramikvaerksted" class="event-dialog" aria-labelledby="keramikvaerksted-titel">
        <div class="event-photo">
            <img class="event-image" src="assets/keramikvaerksted.png" alt="">
            <span class="event-category">Workshop</span>
            <button type="button" class="dialog-close" commandfor="keramikvaerksted" command="close" aria-label="Luk detaljevisning" autofocus>
                <img src="assets/luk.svg" alt="" width="24" height="24">
            </button>
        </div>
        <div class="dialog-content">
            <h2 id="keramikvaerksted-titel">Keramikværksted</h2>
            <ul class="event-meta" role="list" aria-label="Tid, sted og pris">
                <li>
                    <img src="assets/kalender-detalje.svg" alt="" width="20" height="20">
                    <span><time datetime="11-14">Lørdag 14. november</time> kl. <time datetime="13:00">13.00</time></span>
                </li>
                <li>
                    <img src="assets/sted-detalje.svg" alt="" width="20" height="20">
                    <span>Værkstedet</span>
                </li>
                <li>
                    <img src="assets/pris-detalje.svg" alt="" width="20" height="20">
                    <strong>75 kr.</strong>
                </li>
            </ul>
            <p class="event-description">Prøv kræfter med drejeskiven, og lær at forme en lille skål. En keramiker viser, hvordan du centrerer leret og trækker kanten op. Du kan være med, selvom du aldrig har arbejdet med ler før.</p>
        </div>
    </dialog>

    <dialog id="quiz-og-hygge" class="event-dialog" aria-labelledby="quiz-og-hygge-titel">
        <div class="event-photo">
            <img class="event-image" src="assets/quiz-og-hygge.png" alt="">
            <span class="event-category">Fællesskab</span>
            <button type="button" class="dialog-close" commandfor="quiz-og-hygge" command="close" aria-label="Luk detaljevisning" autofocus>
                <img src="assets/luk.svg" alt="" width="24" height="24">
            </button>
        </div>
        <div class="dialog-content">
            <h2 id="quiz-og-hygge-titel">Quiz &amp; hygge</h2>
            <ul class="event-meta" role="list" aria-label="Tid, sted og pris">
                <li>
                    <img src="assets/kalender-detalje.svg" alt="" width="20" height="20">
                    <span><time datetime="11-14">Lørdag 14. november</time> kl. <time datetime="19:00">19.00</time></span>
                </li>
                <li>
                    <img src="assets/sted-detalje.svg" alt="" width="20" height="20">
                    <span>Caféen</span>
                </li>
                <li>
                    <img src="assets/pris-detalje.svg" alt="" width="20" height="20">
                    <strong>Gratis</strong>
                </li>
            </ul>
            <p class="event-description">Kan du genkende en film på en enkelt replik eller en sang på de første tre toner? Tag dit eget hold med, eller find et hold i caféen, inden quizzen går i gang.</p>
        </div>
    </dialog>

    <dialog id="street-food-market" class="event-dialog" aria-labelledby="street-food-market-titel">
        <div class="event-photo">
            <img class="event-image" src="assets/street-food-market.png" alt="">
            <span class="event-category">Mad</span>
            <button type="button" class="dialog-close" commandfor="street-food-market" command="close" aria-label="Luk detaljevisning" autofocus>
                <img src="assets/luk.svg" alt="" width="24" height="24">
            </button>
        </div>
        <div class="dialog-content">
            <h2 id="street-food-market-titel">Street Food Market</h2>
            <ul class="event-meta" role="list" aria-label="Tid, sted og pris">
                <li>
                    <img src="assets/kalender-detalje.svg" alt="" width="20" height="20">
                    <span><time datetime="11-15">Søndag 15. november</time> kl. <time datetime="12:00">12.00</time></span>
                </li>
                <li>
                    <img src="assets/sted-detalje.svg" alt="" width="20" height="20">
                    <span>Gården</span>
                </li>
                <li>
                    <img src="assets/pris-detalje.svg" alt="" width="20" height="20">
                    <strong>Gratis</strong>
                </li>
            </ul>
            <p class="event-description">Gå på opdagelse mellem madboderne i gården, og mød folkene bag de lokale køkkener. Der er gratis adgang til markedet. Du betaler for mad og drikke i de enkelte boder.</p>
        </div>
    </dialog>

    <dialog id="elektronisk-aften" class="event-dialog" aria-labelledby="elektronisk-aften-titel">
        <div class="event-photo">
            <img class="event-image" src="assets/elektronisk-aften.png" alt="">
            <span class="event-category">Musik</span>
            <button type="button" class="dialog-close" commandfor="elektronisk-aften" command="close" aria-label="Luk detaljevisning" autofocus>
                <img src="assets/luk.svg" alt="" width="24" height="24">
            </button>
        </div>
        <div class="dialog-content">
            <h2 id="elektronisk-aften-titel">Elektronisk aften</h2>
            <ul class="event-meta" role="list" aria-label="Tid, sted og pris">
                <li>
                    <img src="assets/kalender-detalje.svg" alt="" width="20" height="20">
                    <span><time datetime="11-20">Fredag 20. november</time> kl. <time datetime="21:00">21.00</time></span>
                </li>
                <li>
                    <img src="assets/sted-detalje.svg" alt="" width="20" height="20">
                    <span>Hovedscenen</span>
                </li>
                <li>
                    <img src="assets/pris-detalje.svg" alt="" width="20" height="20">
                    <strong>150 kr.</strong>
                </li>
            </ul>
            <p class="event-description">Lokale DJs indtager hovedscenen med hver sit bud på elektronisk musik. Aftenen begynder med rolige rytmer, og tempoet stiger, efterhånden som dansegulvet fyldes.</p>
        </div>
    </dialog>

    <dialog id="fotowalk" class="event-dialog" aria-labelledby="fotowalk-titel">
        <div class="event-photo">
            <img class="event-image" src="assets/fotowalk.png" alt="">
            <span class="event-category">Workshop</span>
            <button type="button" class="dialog-close" commandfor="fotowalk" command="close" aria-label="Luk detaljevisning" autofocus>
                <img src="assets/luk.svg" alt="" width="24" height="24">
            </button>
        </div>
        <div class="dialog-content">
            <h2 id="fotowalk-titel">Fotowalk</h2>
            <ul class="event-meta" role="list" aria-label="Tid, sted og pris">
                <li>
                    <img src="assets/kalender-detalje.svg" alt="" width="20" height="20">
                    <span><time datetime="11-21">Lørdag 21. november</time> kl. <time datetime="10:00">10.00</time></span>
                </li>
                <li>
                    <img src="assets/sted-detalje.svg" alt="" width="20" height="20">
                    <span>Mødestedet</span>
                </li>
                <li>
                    <img src="assets/pris-detalje.svg" alt="" width="20" height="20">
                    <strong>50 kr.</strong>
                </li>
            </ul>
            <p class="event-description">Tag dit kamera eller din mobil med på en gåtur gennem byen. Undervejs stopper vi for at fotografere spejlinger, skygger og efterårsfarver. Vi slutter af med at dele et billede fra turen.</p>
        </div>
    </dialog>
</body>
</html>
