<!doctype html>
<html lang="pl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#101827">
    <title>O stronie — Wypożyczalnia Samochodów u Janusza</title>
    <link rel="stylesheet" href="../style_dark.css">

</head>
<body>
    <main>
        <?php include __DIR__ . '/topbar.php'; ?>
        <header class="banner" aria-label="O wypożyczalni">
            <h2 class="banner-label">Wypożyczalnia Samochodów u Janusza</h2>
        </header>
        <section class="content">
            <nav aria-label="Menu główne">
                <button type="button" onclick="window.location.href='../index.php'">Start</button>
                <button type="button" onclick="window.location.href='catalog.php'">Katalog</button>
                <button type="button" onclick="window.location.href='about.php'" aria-current="page" class="active">O stronie</button>
                <button type="button" onclick="window.location.href='contact.php'">Kontakt</button>
            </nav>

            <article class="about-page" style="max-width:100%">
                <div class="about-intro">
                    <p class="eyebrow">Kim jesteśmy</p>
                    <h1>O firmie<span> Pana Janusza.</span></h1>
                    <p class="about-lead"></p>
                </div>

                <div class="about-grid" style="max-width:100%">
                    <section class="card about-card about-card-wide">
                        <p><strong>Wypożyczalnia Samochodów u Janusza</strong> powstała z niewiarygodnej pasji Właściciela - Pana Janusza - do motoryzacji
                         i chęci zapewnienia klientom wygodnego, niezawodnego sposobu podróżowania. W firmie sprawnie i bezproblemowo
                        wypożyczysz samochód w dogodnym terminie oraz w komfortowych warunkach. Poszukaj czegoś dla siebie, a my dowieziemy
                    cię do celu!</p>
                    </section>
                    <section class="card about-card about-card-wide">
                        <h2>Szybki i prosty wynajem</h2>
                        <p>Od początku stawiamy na uczciwe zasady, przejrzyste warunki wynajmu i indywidualne podejście do każdego klienta. 
                        Chcemy, by wypożyczenie samochodu było proste zarówno na co dzień, jak i przed ważnym wyjazdem, dlatego przykładamy ogrom
                        uwagi do każdego zlecenia.</p>
                    </section>
                    <section class="card about-card">
                        <h2>Samochód do Twoich planów</h2>
                        <p>W naszej ofercie znajdują się auta miejskie, kompaktowe, kombi, SUV-y i samochody dostawcze. Pomagamy dobrać pojazd do <strong>potrzeb i budżetu</strong>.</p>
                    </section>
                    <section class="card about-card">
                        <h2>Dbamy o każdy detal</h2>
                        <p>Regularne przeglądy, czystość i odpowiedni stan techniczny aut pomagają nam zadbać o <strong>bezpieczeństwo i komfort podróży</strong>.</p>
                    </section>
                    <section class="card about-card about-card-wide about-highlight">
                        <h2>Pomoc na każdym etapie</h2>
                        <p>Obsługujemy klientów indywidualnych i firmy. Nasz zespół pomaga w wyborze auta, wyjaśnia warunki i sprawnie przeprowadza przez wynajem. <strong>Ty wybierasz cel, my zapewniamy samochód.</strong></p>
                    </section>
                </div>
            </article>
        </section>
    </main>
</body>
</html>
