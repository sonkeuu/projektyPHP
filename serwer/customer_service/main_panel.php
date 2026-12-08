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
                    <p class="eyebrow">Menu pracownika obsługi klienta</p>
                    <p class="about-lead"></p>
                </div>

                <div class="about-grid catalog-grid">
                    <button class="card about-card panel-card" type="button" onclick="window.location.href='search.php'">
                        <span>Wyszukiwarka samochodów</span>
                    </button>
                    <button class="card about-card panel-card" type="button" onclick="window.location.href='harmonogram.php'">
                        <span>Harmonogram wynajmów</span>
                    </button>
                    <button class="card about-card panel-card" type="button" onclick="window.location.href='documents.php'">
                        <span>Dokumenty</span>
                    </button>
                    <button class="card about-card panel-card" type="button" onclick="window.location.href='report.php'">
                        <span>Zgłoś problem techniczny</span>
                    </button>

                </div>
            </article>
        </section>
    </main>
</body>
</html>
