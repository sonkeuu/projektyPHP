<!doctype html>
<html lang="pl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#101827">
    <title>Rezerwacje — Wypożyczalnia Samochodów u Janusza</title>
    <link rel="stylesheet" href="../style_dark.css">

</head>
<body>
    <main>
        <?php include __DIR__ . '/topbar.php'; 
        $rezerwacja = '26724021';
        $samochod = 'Bentley Bentayga Speed';
        $termin_od = '09.12.2026';
        $termin_do = '16.12.2026';
        $oddzial_wyp = 'Katowice';
        $oddzial_odd = 'Kraków';
        ?>

        <section class="content">
            <article class="about-page" style="max-width:100%">
                <div class="about-intro">
                    <p class="eyebrow">Menu administratora</p>
                    <p class="about-lead"></p>
                </div>

                <div class="about-grid catalog-grid">
                    <button class="card about-card panel-card" type="button" onclick="window.location.href='locations.php'">
                        <span>Oddziały</span>
                    </button>
                    <button class="card about-card panel-card" type="button" onclick="window.location.href='employees.php'">
                        <span>Pracownicy i role</span>
                    </button>
                    <button class="card about-card panel-card" type="button" onclick="window.location.href='dictionary.php'">
                        <span>Słownik bazy danych</span>
                    </button>
                    <button class="card about-card panel-card" type="button" onclick="window.location.href='statistics.php'">
                        <span>Statystyki i finanse</span>
                    </button>

                </div>
            </article>
        </section>
    </main>
</body>
</html>
