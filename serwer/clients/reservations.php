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
        $termin_od = '20.12.2027';
        $termin_do = '27.12.2027';
        $oddzial_wyp = 'Gliwice';
        $oddzial_odd = 'Katowice';

        ?>

        <section class="content">
            <nav aria-label="Menu główne">
                <button type="button" onclick="window.location.href='../index.php'">Powrót do strony głównej</button>
            </nav>

            <article class="about-page" style="max-width:100%">
                <div class="about-intro">
                    <p class="eyebrow">Moje rezerwacje</p>
                    <p class="about-lead"></p>
                </div>

                <div class="about-grid" style="max-width:100%">
                    <section class="card about-card about-card-wide">
                        <p><strong>Oczekujące</strong><br>

                        <?php
                        echo "<table border=0 style='width:100%;text-align:center'><tr>
                        <td><strong>Nr rezerwacji:</strong> $rezerwacja</td>
                        <td><strong>Samochód:</strong> $samochod</td>
                        <td><strong>Termin realizacji:</strong> $termin_od - $termin_do</td>
                        <td><strong>Oddziały:</strong> $oddzial_wyp -> $oddzial_odd</td>
                        <td>";  ?>
                        <button class="button-primary nav button" type="button" onclick="window.location.href='reservations_detail.php'">Zobacz</button>
                        <?php 
                        echo "</td>
                        </td></tr>
                        
                        </table>"
                        ?>
                    
                    </p>
                    </section>
                    <section class="card about-card about-card-wide">
                        <p><strong>Zrealizowane</strong><br>
                        ...</p>
                    </section>
                    <section class="card about-card about-card-wide">
                        <p><strong>Anulowane</strong><br>
                        ...</p>
                    </section>
                </div>
            </article>
        </section>
    </main>
</body>
</html>
