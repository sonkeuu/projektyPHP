<!doctype html>
<html lang="pl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#101827">
    <title>Lokalizacje — Wypożyczalnia Samochodów u Janusza</title>
    <link rel="stylesheet" href="../style_dark.css">

</head>
<body>
    <?php
    $miasto = "Gliwice";
    ?>
    <main>
        <?php include __DIR__ . '/topbar.php'; ?>
        <section class="content">
            <nav aria-label="Menu główne">
                <button type="button" onclick="window.location.href='city.php'" aria-current="page" class="active">O lokalizacji</button>
                <button type="button" onclick="window.location.href='cars.php'">Flota</button>
                <button type="button" onclick="window.location.href='city.php'" >Katowice</button>
                <button type="button" onclick="window.location.href='city.php'" aria-current="page" class="active">Gliwice</button>
                <button type="button" onclick="window.location.href='city.php'" >Kraków</button>
            </nav>

            <article class="about-page" style="max-width:100%">
                <div class="about-intro">
                    <h1>Oddział<span> Gliwice</span></h1>
                    <p class="about-lead"></p>
                </div>

                <div class="about-grid" style="max-width:100%">
                    <section class="card about-card">
                        <h2>O oddziale</h2>
                        <p>Jedna z naszych lokalizacji znajduje się na ulicy Przykładowej 00/00 w Gliwicach.
                            Na miejscu oferujemy szeroki wybór samochodów różnych klas – od niewielkich aut miejskich, 
                            idealnych do poruszania się po centrum, po przestronne SUV-y i samochody rodzinne przeznaczone 
                            na dłuższe podróże. Nasi pracownicy pomogą w wyborze odpowiedniego pojazdu, wyjaśnią wszystkie warunki
                            wynajmu oraz zadbają o sprawny przebieg czynności związanych z odbiorem i zwrotem samochodu. 
                            W oddziale można też uzyskać informacje dotyczące dostępności pojazdów, aktualnego cennika 
                            oraz dodatkowych pakietów ubezpieczeniowych. Zapraszamy do odwiedzenia naszego 
                            oddziału.<br><br>
                            -> Pojazdy w oddziale: <strong>21</strong><br>
                            -> Pojazdy we wszystkich oddziałach: <strong>35</strong><br>
                            -> W trasie: <strong>34</strong><br>
                            -> Cała flota: <strong>90</strong><br>
                        </p>
                    </section>
                    <section class="card about-card">
                        <br><br><p>Tu pojawi się zdjęcie budynku oraz przewijanie na podgląd mapy budynku.</p><br><br>
                    </section>
                </div>
            </article>
        </section>
    </main>
</body>
</html>
