<!doctype html>
<html lang="pl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#101827">
    <title>Flota — Wypożyczalnia Samochodów u Janusza</title>
    <link rel="stylesheet" href="../style_dark.css">

</head>
<body>
    <?php
    $miasto = "Gliwice";
    $woddziale = 21;
    $woddzialachwszedzie = 35;
    $wtrasie = 34;
    $suma = 90;

    $rezerwacja = '76';
    $samochod = 'Bentley Bentayga Speed';
    $rezerwacja2 = '64';
    $samochod2 = 'Toyota Auris';
    $termin_od = '09.12.2026';
    $termin_do = '16.12.2026';
    $oddzial_wyp = 'Katowice';
    $oddzial = 'Kraków';
    $status = 'W trasie';
    $status2 = 'W oddziale';
    ?>
    <main>
        <?php include __DIR__ . '/topbar.php'; ?>
        <section class="content">
            <nav aria-label="Menu główne">
                <button type="button" onclick="window.location.href='city.php'" >O lokalizacji</button>
                <button type="button" onclick="window.location.href='cars.php'" aria-current="page" class="active">Flota</button>
                <button type="button" onclick="window.location.href='city.php'" >Katowice</button>
                <button type="button" onclick="window.location.href='city.php'" aria-current="page" class="active">Gliwice</button>
                <button type="button" onclick="window.location.href='city.php'" >Kraków</button>
            </nav>
                            <div class="statistics-metrics">
                    <section class="card statistics-card">
                        <p class="statistics-card-label">W oddziale</p>
                        <p class="statistics-card-value"><?= $woddziale ?></p>
                        <!-- <p class="statistics-card-note">Wpłaty z opłaconych rezerwacji</p> -->
                    </section>
                    <section class="card statistics-card">
                        <p class="statistics-card-label">We wszystkich oddziałach</p>
                        <p class="statistics-card-value"><?= $woddzialachwszedzie ?></p>
                        <!-- <p class="statistics-card-note">Koszty operacyjne i utrzymania floty</p> -->
                    </section>
                    <section class="card statistics-card">
                        <p class="statistics-card-label">W trasie</p>
                        <p class="statistics-card-value"><?= $wtrasie ?></p>
                        <!-- <p class="statistics-card-note">Przychody minus koszty</p> -->
                    </section>
                    <section class="card statistics-card">
                        <p class="statistics-card-label">Cała flota</p>
                        <p class="statistics-card-value"><?= $suma ?></p>
                    </section>
                </div>
            <article class="about-page" style="max-width:100%">

                <form class="sort-toolbar" action="search.php" method="get">
                    <label class="sort-toolbar-label" for="sort-order">Sortowanie</label>
                    <select class="form-control" id="sort-order" name="sort">
                        <option value="popularityu">ID rosnąco</option>
                        <option value="popularityd">ID malejąco</option>
                        <option value="ocenyu">Nazwa rosnąco</option>
                        <option value="ocenyd">Nazwa malejąco</option>
                        <option value="cenau">Status rosnąco</option>
                        <option value="cenad">Status malejąco</option>
                    </select>
                    <button class="button-primary nav button" type="submit">Szukaj</button>
                    <button class="button-primary nav button" type="button" onclick="window.location.href='add_car.php'">Dodaj pojazd</button>
                </form>

                <div class="about-grid" style="max-width:100%">

                    <section class="card about-card about-card-wide">
                        <?php
                        echo "<table border=0 style='width:100%;text-align:center'><tr>
                        <td style='width: 150px;'><strong>ID:</strong> $rezerwacja</td>
                        <td><strong>Samochód:</strong> $samochod</td>";?>
                        <td style='width: 150px;'><span class="statistics-status-road"><?= htmlspecialchars($status, ENT_QUOTES, 'UTF-8') ?></span></td>
                        <?php echo "<td style='width: 150px;'>";  ?>
                        <button class="button-primary nav button" type="button" onclick="window.location.href='reservations_detail.php'">Zobacz</button>
                        <?php echo "</td></td></tr></table>"
                        ?>
                    </p>
                    </section>
                    <section class="card about-card about-card-wide">
                        <?php
                        echo "<table border=0 style='width:100%;text-align:center'><tr>
                        <td style='width: 150px;'><strong>ID:</strong> $rezerwacja2</td>
                        <td><strong>Samochód:</strong> $samochod2</td>";?>
                        <td style='width: 150px;'><span class="statistics-status-road"><?= htmlspecialchars($status2, ENT_QUOTES, 'UTF-8') ?></span></td>
                        <?php echo "<td style='width: 150px;'>";  ?>
                        <button class="button-primary nav button" type="button" onclick="window.location.href='reservations_detail.php'">Zobacz</button>
                        <?php echo "</td></td></tr></table>"
                        ?>
                    </p>
                    </section>
                    <section class="card about-card about-card-wide">
                        <?php
                        echo "<table border=0 style='width:100%;text-align:center'><tr>
                        <td style='width: 150px;'><strong>ID:</strong> ... </td>
                        <td><strong>Samochód:</strong> ...</td>";?>
                        <td style="width: 150px;"><span class="statistics-status-road"><?= htmlspecialchars("...", ENT_QUOTES, 'UTF-8') ?></span></td>
                        <?php echo "<td style='width: 150px;'>";  ?>
                        <button class="button-primary nav button" type="button" onclick="window.location.href='reservations_detail.php'">Zobacz</button>
                        <?php echo "</td></td></tr></table>"
                        ?>
                    </p>
                    </section>
                    <section class="card about-card about-card-wide">
                        <?php
                        echo "<table border=0 style='width:100%;text-align:center'><tr>
                        <td style='width: 150px;'><strong>ID:</strong> ... </td>
                        <td><strong>Samochód:</strong> ...</td>";?>
                        <td style="width: 150px;"><span class="statistics-status-road"><?= htmlspecialchars("...", ENT_QUOTES, 'UTF-8') ?></span></td>
                        <?php echo "<td style='width: 150px;'>";  ?>
                        <button class="button-primary nav button" type="button" onclick="window.location.href='reservations_detail.php'">Zobacz</button>
                        <?php echo "</td></td></tr></table>"
                        ?>
                    </p>
                    </section>

                </div>

            </article>
        </section>
    </main>
</body>
</html>
