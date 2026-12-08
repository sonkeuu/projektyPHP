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
                    <p class="eyebrow">Dokumenty</p>
                    <p class="about-lead"></p>
                </div>

                <div class="about-grid documents-grid">
                    <button class="card about-card panel-card" type="button" onclick="window.location.href='.php'">
                        <span>Umowa rezerwacji</span>
                    </button>
                    <button class="card about-card panel-card" type="button" onclick="window.location.href='.php'">
                        <span>Umowa wynajmu</span>
                    </button>
                    <button class="card about-card panel-card" type="button" onclick="window.location.href='.php'">
                        <span>Karta Klienta</span>
                    </button>
                    <button class="card about-card panel-card" type="button" onclick="window.location.href='.php'">
                        <span>Protokół wydania pojazdu</span>
                    </button>
                    <button class="card about-card panel-card" type="button" onclick="window.location.href='.php'">
                        <span>Protokół zwrotu</span>
                    </button>
                    <button class="card about-card panel-card" type="button" onclick="window.location.href='.php'">
                        <span>Protokół szkody</span>
                    </button>
                    <button class="card about-card panel-card" type="button" onclick="window.location.href='.php'">
                        <span>Formularz płatności</span>
                    </button>
                    <button class="card about-card panel-card" type="button" onclick="window.location.href='.php'">
                        <span>Karta naprawy</span>
                    </button>
                    <button class="card about-card panel-card" type="button" onclick="window.location.href='.php'">
                        <span>Karta gotowości pojazdu</span>
                    </button>
                    <button class="card about-card panel-card" type="button" onclick="window.location.href='.php'">
                        <span>Faktura</span>
                    </button>
                    <button class="card about-card panel-card documents-print-button" type="button" onclick="window.print()">
                        <span>Drukuj</span>
                    </button>

                </div>
            </article>
        </section>
        <section>
            
        </section>
    </main>
    <script>
        document.querySelectorAll('.documents-grid .panel-card:not(.documents-print-button)').forEach((button) => {
            button.addEventListener('click', () => {
                document.querySelectorAll('.documents-grid .panel-card').forEach((item) => {
                    item.classList.remove('is-active');
                });
                button.classList.add('is-active');
            }, true);
        });
    </script>
</body>
</html>
