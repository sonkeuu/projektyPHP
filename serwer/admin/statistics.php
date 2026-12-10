<!doctype html>
<html lang="pl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#101827">
    <title>Statystyki finansowe — Wypożyczalnia Samochodów u Janusza</title>
    <link rel="stylesheet" href="../style_dark.css">
    <style>
        .statistics-tools { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; margin: 30px 0; }
        .statistics-tools > * { box-sizing: border-box; width: 100%; min-width: 0; margin: 0; }
        .statistics-sort-panel { display: flex; align-items: center; justify-content: center; gap: 12px; padding: 24px; border: 1px solid rgb(0 0 0 / 9%); border-radius: 16px; background: linear-gradient(145deg, rgb(0 0 0 / 5%), rgb(0 0 0 / 2%)); }
        .statistics-sort-panel .form-control { width: min(100%, 300px); min-height: 40px; }
        .statistics-date-fields { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
        .statistics-date-fields .form-control { width: 100%; min-height: 40px; }
        @media (max-width: 760px) {
            .statistics-tools { grid-template-columns: 1fr; }
            .statistics-sort-panel { flex-wrap: wrap; }
        }
        @media (max-width: 560px) {
            .statistics-sort-panel { align-items: stretch; flex-direction: column; }
            .statistics-sort-panel .form-control { width: 100%; }
            .statistics-date-fields { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <main>
        <?php include __DIR__ . '/topbar.php';
        $okres = 'od początku roku 2026 do teraz';
        $przychod = 486500;
        $koszty = 312800;
        $zysk = $przychod - $koszty;
        $oplaconeRezerwacje = 184;
        $sredniaWartosc = $przychod / $oplaconeRezerwacje;

        $przychodyMiesieczne = [
            ['miesiac' => 'Styczeń', 'kwota' => 28500],
            ['miesiac' => 'Luty', 'kwota' => 31200],
            ['miesiac' => 'Marzec', 'kwota' => 35400],
            ['miesiac' => 'Kwiecień', 'kwota' => 38200],
            ['miesiac' => 'Maj', 'kwota' => 42100],
            ['miesiac' => 'Czerwiec', 'kwota' => 46800],
            ['miesiac' => 'Lipiec', 'kwota' => 51200],
            ['miesiac' => 'Sierpień', 'kwota' => 49300],
            ['miesiac' => 'Wrzesień', 'kwota' => 42600],
            ['miesiac' => 'Październik', 'kwota' => 39800],
            ['miesiac' => 'Listopad', 'kwota' => 36500],
            ['miesiac' => 'Grudzień', 'kwota' => 44900],
        ];
        $najwyzszyPrzychod = max(array_column($przychodyMiesieczne, 'kwota'));

        $kosztyWedlugKategorii = [
            ['nazwa' => 'Serwis i naprawy', 'kwota' => 108400],
            ['nazwa' => 'Leasing i finansowanie', 'kwota' => 84200],
            ['nazwa' => 'Ubezpieczenia', 'kwota' => 49200],
            ['nazwa' => 'Przygotowanie i czyszczenie', 'kwota' => 31800],
            ['nazwa' => 'Administracja i obsługa', 'kwota' => 39200],
        ];
        $najwyzszyKoszt = max(array_column($kosztyWedlugKategorii, 'kwota'));

        $ostatniePlatnosci = [
            ['data' => '10.12.2026', 'rezerwacja' => '26724021', 'metoda' => 'Karta płatnicza', 'status' => 'Opłacona', 'kwota' => 5280],
            ['data' => '09.12.2026', 'rezerwacja' => '26723984', 'metoda' => 'BLIK', 'status' => 'Opłacona', 'kwota' => 2140],
            ['data' => '08.12.2026', 'rezerwacja' => '26723890', 'metoda' => 'Przelew bankowy', 'status' => 'Opłacona', 'kwota' => 3760],
            ['data' => '07.12.2026', 'rezerwacja' => '26723775', 'metoda' => 'Płatność gotówką', 'status' => 'Opłacona', 'kwota' => 1890],
            ['data' => '...', 'rezerwacja' => '...', 'metoda' => '...', 'status' => '...', 'kwota' => 000],
            ['data' => '...', 'rezerwacja' => '...', 'metoda' => '...', 'status' => '...', 'kwota' => 000],
            ['data' => '...', 'rezerwacja' => '...', 'metoda' => '...', 'status' => '...', 'kwota' => 000],
            ['data' => '...', 'rezerwacja' => '...', 'metoda' => '...', 'status' => '...', 'kwota' => 000],
            ['data' => '...', 'rezerwacja' => '...', 'metoda' => '...', 'status' => '...', 'kwota' => 000],
            ['data' => '...', 'rezerwacja' => '...', 'metoda' => '...', 'status' => '...', 'kwota' => 000],

            
        ];
        $formatZl = static function ($kwota): string {
            return number_format($kwota, 0, ',', ' ') . ' zł';
        };
        ?>

        <section class="content">
            <article class="about-page statistics-page">
                <div class="about-intro">
                    <p class="eyebrow">Menu administratora</p>
                    <h1>Statystyki</h1>
                    <p class="statistics-period">Podsumowanie za okres: <?= htmlspecialchars($okres, ENT_QUOTES, 'UTF-8') ?></p>
                </div>

                <div class="statistics-metrics">
                    <section class="card statistics-card">
                        <p class="statistics-card-label">Przychody</p>
                        <p class="statistics-card-value"><?= $formatZl($przychod) ?></p>
                        <!-- <p class="statistics-card-note">Wpłaty z opłaconych rezerwacji</p> -->
                    </section>
                    <section class="card statistics-card">
                        <p class="statistics-card-label">Koszty i straty</p>
                        <p class="statistics-card-value"><?= $formatZl($koszty) ?></p>
                        <!-- <p class="statistics-card-note">Koszty operacyjne i utrzymania floty</p> -->
                    </section>
                    <section class="card statistics-card">
                        <p class="statistics-card-label">Wynik finansowy</p>
                        <p class="statistics-card-value"><?= $formatZl($zysk) ?></p>
                        <!-- <p class="statistics-card-note">Przychody minus koszty</p> -->
                    </section>
                    <section class="card statistics-card">
                        <p class="statistics-card-label">Średnia wartość rezerwacji</p>
                        <p class="statistics-card-value"><?= $formatZl($sredniaWartosc) ?></p>
                        <!-- <p class="statistics-card-note">Na podstawie <?= (int)$oplaconeRezerwacje ?> opłaconych rezerwacji</p> -->
                    </section>
                </div>
                <div class="statistics-tools">
                    <section class="card about-card search-card" aria-labelledby="statistics-search-title">
                        <div class="search-heading">
                            <h2 id="statistics-search-title">Finanse na okres</h2>
                        </div>
                        <div class="car-search">
                            <div class="statistics-date-fields">
                                <label class="form-field search-field">
                                    <span>Data od</span>
                                    <input class="form-control" type="date" name="data_od">
                                </label>
                                <label class="form-field search-field">
                                    <span>Data do</span>
                                    <input class="form-control" type="date" name="data_do">
                                </label>
                            </div>
                            <br>
                            <button type="button" class="button-primary nav button">Szukaj</button>
                        </div>
                    </section>
                    <div class="statistics-sort-panel" aria-label="Sortowanie płatności">
                        <label class="sort-toolbar-label" for="statistics-sort-order">Sortowanie</label>
                        <select class="form-control" id="statistics-sort-order" name="sort">
                            <option value="date-desc">Od najnowszych</option>
                            <option value="date-asc">Od najstarszych</option>
                            <option value="amount-desc">Kwota: od najwyższej</option>
                            <option value="amount-asc">Kwota: od najniższej</option>
                            <option value="status">Według statusu</option>
                        </select>
                        <button class="button-primary nav button" type="button">Sortuj</button>
                    </div>
                </div>

                <div class="statistics-panels">
                    <section class="card statistics-card statistics-section">
                        <h2 class="statistics-section-title">Przychody w miesiącach</h2>
                        <div class="statistics-chart" role="img" aria-label="Wykres przychodów miesięcznych w złotych">
                            <?php foreach ($przychodyMiesieczne as $miesiac): ?>
                                <?php $szerokosc = ($miesiac['kwota'] / $najwyzszyPrzychod) * 100; ?>
                                <div class="statistics-chart-row">
                                    <span><?= htmlspecialchars($miesiac['miesiac'], ENT_QUOTES, 'UTF-8') ?></span>
                                    <div class="statistics-bar-track"><div class="statistics-bar" style="width: <?= number_format($szerokosc, 1, '.', '') ?>%"></div></div>
                                    <span class="statistics-chart-value"><?= $formatZl($miesiac['kwota']) ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </section>

                    <section class="card statistics-card statistics-section">
                        <h2 class="statistics-section-title">Koszty według kategorii</h2>
                        <div class="statistics-expenses">
                            <?php foreach ($kosztyWedlugKategorii as $kategoria): ?>
                                <?php $szerokosc = ($kategoria['kwota'] / $najwyzszyKoszt) * 100; ?>
                                <div class="statistics-expense">
                                    <span class="statistics-expense-label"><?= htmlspecialchars($kategoria['nazwa'], ENT_QUOTES, 'UTF-8') ?></span>
                                    <span class="statistics-expense-value"><?= $formatZl($kategoria['kwota']) ?></span>
                                    <div class="statistics-expense-track"><div class="statistics-expense-bar" style="width: <?= number_format($szerokosc, 1, '.', '') ?>%"></div></div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </section>
                </div>

                <section class="card statistics-card statistics-section">
                    <h2 class="statistics-section-title">Ostatnie płatności</h2>
                    <div class="statistics-table-wrap">
                        <table class="statistics-table">
                            <thead>
                                <tr><th>Data</th><th>Rezerwacja</th><th>Metoda płatności</th><th>Status</th><th>Kwota</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach ($ostatniePlatnosci as $platnosc): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($platnosc['data'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars($platnosc['rezerwacja'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars($platnosc['metoda'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><span class="statistics-status"><?= htmlspecialchars($platnosc['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                        <td><strong><?= $formatZl($platnosc['kwota']) ?></strong></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </section>
            </article>
        </section>
    </main>
</body>
</html>
