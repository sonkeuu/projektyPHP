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
                <button type="button" onclick="window.location.href='catalog.php'" aria-current="page" class="active">Katalog</button>
                <button type="button" onclick="window.location.href='about.php'">O stronie</button>
                <button type="button" onclick="window.location.href='contact.php'">Kontakt</button>
            </nav>

                        <article class="about-page" style="max-width:100%">
                <div class="about-intro">
                    <p class="eyebrow">wybierz samochód według własnych potrzeb i celu</p>
                    <h1>Zobacz<span> co oferujemy.</span></h1>
                    <p class="about-lead"></p>
                </div>

                <div class="about-grid catalog-grid">
                    <section class="card about-card">
                        <h2>Tu będzie zdjęcie samochodu</h2><br><br><br>
                        <div class="description">Fiat Seicento</div>
                    </section>
                    <section class="card about-card">
                        <h2>Tu będzie zdjęcie samochodu</h2><br><br><br>
                        <div class="description">A tu jego opis marki</div>
                    </section>
                    <section class="card about-card">
                        <h2>Tu będzie zdjęcie samochodu</h2><br><br><br>
                        <div class="description">A tu jego opis marki</div>
                    </section>
                    <section class="card about-card">
                        <h2>Tu będzie zdjęcie samochodu</h2><br><br><br>
                        <div class="description">A tu jego opis marki</div>

                    </section>
                </div>

                <div class="about-grid catalog-grid">
                    <section class="card about-card">
                        <h2>Tu będzie zdjęcie samochodu</h2><br><br><br>
                        <div class="description">A tu jego opis marki</div>
                    </section>
                    <section class="card about-card">
                        <h2>Tu będzie zdjęcie samochodu</h2><br><br><br>
                        <div class="description">A tu jego opis marki</div>
                    </section>
                    <section class="card about-card">
                        <h2>Tu będzie zdjęcie samochodu</h2><br><br><br>
                        <div class="description">A tu jego opis marki</div>
                    </section>
                    <section class="card about-card">
                        <h2>Tu będzie zdjęcie samochodu</h2><br><br><br>
                        <div class="description">A tu jego opis marki</div>

                    </section>
                </div>

            <!-- <h1>Nazwa strony</h1> -->

        </section>
    </main>
</body>
</html>

