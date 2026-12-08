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
        $pakiet = 'Full';
        $status = 'Opłacone';
        $kropki = '...';
        $godzina = "8:30";
        ?>

        <section class="content">

            <article class="about-page" style="max-width:100%">
                <div class="about-intro">
                    <p class="eyebrow">Harmonogram rezerwacji</p>
                    <p class="about-lead"></p>
                </div>

                <div class="about-grid" style="max-width:100%">

                    <section class="card about-card about-card-wide">
                        <p><strong>8.12.2026</strong><br>
                        <?php
                        echo "<table border=0 style='width:100%;text-align:center'><tr>
                        <td><strong>Godzina:</strong> $godzina</td>
                        <td><strong>Nr rezerwacji:</strong> $rezerwacja</td>
                        <td><strong>Samochód:</strong> $samochod</td>
                        <td><strong>Oddziały:</strong> $oddzial_wyp -> $oddzial_odd</td>
                        <td>";  ?>
                        <button class="button-primary nav button" type="button" onclick="window.location.href='reservations_detail.php'">Zobacz</button>
                        <?php echo "</td><td>" ?>
                        <label>
                            <input type="checkbox" name="regulamin" value="tak">
                            Gotowe
                        </label>
                        <?php 
                        echo "</td>
                        </td></tr>
                        "
                        ?>
                        <?php
                            for ($i = 0; $i < 5; $i++) {
                        echo "<tr>
                        <td><strong>Godzina:</strong> $kropki</td>
                        <td><strong>Nr rezerwacji:</strong> $kropki</td>
                        <td><strong>Samochód:</strong> $kropki</td>
                        <td><strong>Oddziały:</strong> $kropki -> $kropki</td>
                        <td>";  ?>
                        <button class="button-primary nav button" type="button" onclick="window.location.href='reservations_detail.php'">Zobacz</button>
                        <?php echo "</td><td>" ?>
                        <label>
                            <input type="checkbox" name="regulamin" value="tak">
                            Gotowe
                        </label>
                        <?php 
                        echo "</td>
                        </td></tr>";
                            }
                        echo "</table>";?>
                    </p>
                    </section>

                    <section class="card about-card about-card-wide">
                        <p><strong>9.12.2026</strong><br>
                        <?php
                            for ($i = 0; $i < 2; $i++) {
                        echo "<table border=0 style='width:100%;text-align:center'><tr>
                        <td><strong>Godzina:</strong> $kropki</td>
                        <td><strong>Nr rezerwacji:</strong> $kropki</td>
                        <td><strong>Samochód:</strong> $kropki</td>
                        <td><strong>Oddziały:</strong> $kropki -> $kropki</td>
                        <td>";  ?>
                        <button class="button-primary nav button" type="button" onclick="window.location.href='reservations_detail.php'">Zobacz</button>
                        <?php echo "</td><td>" ?>
                        <label>
                            <input type="checkbox" name="regulamin" value="tak">
                            Gotowe
                        </label>
                        <?php 
                        echo "</td>
                        </td></tr>";
                            }
                        echo "</table>";?>
                    </p>
                    </section>

                    <section class="card about-card about-card-wide">
                        <p><strong>10.12.2026</strong><br>
                        <?php
                            for ($i = 0; $i < 6; $i++) {
                        echo "<table border=0 style='width:100%;text-align:center'><tr>
                        <td><strong>Godzina:</strong> $kropki</td>
                        <td><strong>Nr rezerwacji:</strong> $kropki</td>
                        <td><strong>Samochód:</strong> $kropki</td>
                        <td><strong>Oddziały:</strong> $kropki -> $kropki</td>
                        <td>";  ?>
                        <button class="button-primary nav button" type="button" onclick="window.location.href='reservations_detail.php'">Zobacz</button>
                        <?php echo "</td><td>" ?>
                        <label>
                            <input type="checkbox" name="regulamin" value="tak">
                            Gotowe
                        </label>
                        <?php 
                        echo "</td>
                        </td></tr>";
                            }
                        echo "</table>";?>
                    </p>
                    </section>
                </div>
            </article>
        </section>
    </main>
</body>
</html>
