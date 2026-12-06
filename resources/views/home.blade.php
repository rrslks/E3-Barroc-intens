
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Barroc Intens | Koffie met karakter</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Big+Shoulders+Display:wght@600;700;800&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
</head>

<body>

    <!-- HEADER -->
    <header class="header">
        <a href="#" class="logo">
            <span>Barroc.</span>
            <span>Intens</span>
        </a>

        <nav>
            <a href="#apparaten">Koffie apparaten</a>
            <a href="#koffiebonen">Koffiebonen</a>
            <a href="#team">Ons team</a>
        </nav>
    </header>

    <!-- HERO -->
    <section class="hero">
        <div class="hero-content">
            <p class="eyebrow">BARROC INTENS</p>
            <h1>KOFFIE MET<br><span>KARAKTER.</span></h1>
            <p>De Italiaanse koffiebeleving, rechtstreeks naar jouw onderneming.</p>

            <a href="#apparaten" class="button">
                Ontdek onze machines →
            </a>
        </div>
    </section>

    <!-- KOFFIE APPARATEN -->
    <section class="section" id="apparaten">
        <div class="section-heading">
            <p class="eyebrow">ONS ASSORTIMENT</p>
            <h2>KOFFIE APPARATEN</h2>
            <p>Ontdek onze machines en vind de perfecte koffiebeleving.</p>
        </div>

        <div class="machine-grid">

            <article class="machine-card">
                <div class="machine-image">
                    <span>AFBEELDING VOLGT</span>
                </div>
                <div class="machine-info">
                    <h3>Italian Light</h3>
                    <p>Barroc Intens Italian Light</p>
                    <strong>€499,- <small>/ maand</small></strong>
                </div>
            </article>

            <article class="machine-card">
                <div class="machine-image">
                    <span>AFBEELDING VOLGT</span>
                </div>
                <div class="machine-info">
                    <h3>Italian</h3>
                    <p>Barroc Intens Italian</p>
                    <strong>€599,- <small>/ maand</small></strong>
                </div>
            </article>

            <article class="machine-card">
                <div class="machine-image">
                    <span>AFBEELDING VOLGT</span>
                </div>
                <div class="machine-info">
                    <h3>Italian Deluxe</h3>
                    <p>Barroc Intens Italian Deluxe</p>
                    <strong>€799,- <small>/ maand</small></strong>
                </div>
            </article>

                        <article class="machine-card">
                <div class="machine-image">
                    <span>AFBEELDING VOLGT</span>
                </div>
                <div class="machine-info">
                    <h3>Italian Deluxe Special</h3>
                    <p>Barroc Intens Italian Deluxe Special</p>
                    <strong>€999,- <small>/ maand</small></strong>
                </div>
            </article>

        </div>
    </section>

    <!-- KOFFIEBONEN -->
    <section class="section coffee-section" id="koffiebonen">
        <div class="section-heading">
            <p class="eyebrow">ONS ASSORTIMENT</p>
            <h2>KOFFIEBONEN</h2>
            <p>Ontdek onze koffiebonen en vind jouw favoriete smaak.</p>
        </div>

        <div class="coffee-grid">
            <article class="coffee-card">
                <img class="coffee-image" src="{{ asset('images/boon1.webp') }}" alt="Groene koffiebonen voor Espresso Beneficio">
                <div class="coffee-info">
                    <h3>Espresso Beneficio</h3>
                    <span class="coffee-code">S239KLIUP</span>
                    <p>Een toegankelijke en zachte koffie. Afkomstig van Finca El Limoncillo, een weelderige plantage aan de rand van het regenwoud in de Matagalpa-regio in Nicaragua.</p>
                    <strong>€21,60 <small>/ kg excl. btw</small></strong>
                </div>
            </article>

            <article class="coffee-card">
                <img class="coffee-image" src="{{ asset('images/boon2.jpg') }}" alt="Yellow Bourbon Brasil koffiebonen">
                <div class="coffee-info">
                    <h3>Yellow Bourbon Brasil</h3>
                    <span class="coffee-code">S239MNKLL</span>
                    <p>Koffie van de oorspronkelijke koffiestruik (de Bourbon) met gele koffiebessen. Deze zeldzame koffie heeft de afgelopen 20 jaar steeds meer erkenning gekregen en vele prijzen gewonnen.</p>
                    <strong>€23,20 <small>/ kg excl. btw</small></strong>
                </div>
            </article>

            <article class="coffee-card">
                <img class="coffee-image" src="{{ asset('images/boon3.jpg') }}" alt="Geroosterde koffiebonen voor Espresso Roma">
                <div class="coffee-info">
                    <h3>Espresso Roma</h3>
                    <span class="coffee-code">S239IPPSD</span>
                    <p>Een Italiaanse espresso met een krachtig karakter en een aromatische afdronk.</p>
                    <strong>€20,80 <small>/ kg excl. btw</small></strong>
                </div>
            </article>

            <article class="coffee-card">
                <img class="coffee-image" src="{{ asset('images/boon4.jpg') }}" alt="Red Honey Honduras koffiebonen">
                <div class="coffee-info">
                    <h3>Red Honey Honduras</h3>
                    <span class="coffee-code">S239EVVFS</span>
                    <p>Deze koffie is geproduceerd volgens de honey-methode. De koffieboon droogt in haar vruchtvlees, waardoor de zoete fruitsmaak diep in de boon trekt. Dat levert een extra zoete koffie op.</p>
                    <strong>€27,80 <small>/ kg excl. btw</small></strong>
                </div>
            </article>
        </div>
    </section>


    <!-- ONS TEAM -->
    <section class="section team-section" id="team">
        <div class="section-heading">
            <p class="eyebrow">DE GEZICHTEN ACHTER DE KOFFIE</p>
            <h2>ONS TEAM</h2>
            <p>Maak kennis met de mensen achter Barroc Intens.</p>
        </div>

        <div class="team-grid">
            @for ($i = 1; $i <= 8; $i++)
                <article class="team-card">
                    <div class="team-image">
                        <span>FOTO</span>
                    </div>

                    <div class="team-info">
                        <h3>Teamlid {{ sprintf('%02d', $i) }}</h3>
                        <p>Barroc Intens</p>
                    </div>
                </article>
            @endfor
        </div>
    </section>

    <!-- FOOTER -->
    <footer>
        <div class="footer-logo">
            BARROC. INTENS
        </div>
        <p>Heerlijk wakkere koffie.</p>
        <p class="copyright">© {{ date('Y') }} Barroc Intens</p>
    </footer>

</body>
</html>
