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
        $id_pracownika = '131';
        $imie = 'Karol';
        $nazwisko = 'Nowak';
        $oddzial = 'Gliwice';
        $rola = 'Obsługa klienta';
        $id_pracownika2 = '130';
        $imie2 = 'Aneta';
        $nazwisko2 = 'Szymczyk';
        $oddzial2 = 'Gliwice';
        $rola2 = 'Księgowy';
        $kropki = '...';
        $data_urodzenia = '01.01.1990';
        $miejsce = 'Rejestracja';
        $pokoj = '103';
        ?>

        <section class="content">

            <article class="about-page" style="max-width:100%">
                <div class="about-intro">
                    <p class="eyebrow">Menu administratora</p>
                    <h1>Pracownicy</h1>
                    <p class="about-lead"></p>
                </div>

                <div class="employee-tools">
                    <section class="card about-card search-card" id="search">
                        <div class="search-heading">
                            <h2>Wyszukaj pracownika</h2>
                        </div>
                        <form class="car-search" action="index.php#search" method="get">
                            <div class="search-fields">
                                <!-- <label class="form-field search-field">
                                    <span>Szukaj</span>
                                    <input class="form-control" type="search" name="fraza" placeholder="">
                                </label> -->
                                <label class="form-field search-field">
                                    <span>Rola</span>
                                    <select class="form-control" name="kategoria">
                                        <option value="">Wszystkie role</option>
                                        <option value="kierownik">Kierownik</option>
                                        <option value="pracownik">Obsługa klienta</option>
                                        <option value="ksiegowy">Księgowy</option>
                                        <option value="kadry">Kadry</option>
                                        <option value="mechanik">Mechanik</option>
                                        <option value="admin">Administrator</option>
                                    </select>
                                </label>
                                <label class="form-field search-field">
                                    <span>Oddział</span>
                                    <select class="form-control" name="kategoria">
                                        <option value="">Wszystkie oddziały</option>
                                        <option value="katowice">Katowice</option>
                                        <option value="krakow">Kraków</option>
                                        <option value="gliwice">Gliwice</option>
                                    </select>
                                </label>

                            </div><br>
                            <!-- <button class="button-primary nav button" type="submit">Szukaj</button> -->
                            <button type="button" class="button-primary nav button" onclick="window.location.href='clients/catalog_search.php'">Szukaj</button>
                        </form>
                    </section>
                    <form class="sort-toolbar employee-sort-toolbar" action="search.php" method="get">
                        <label class="sort-toolbar-label" for="sort-order">Sortowanie</label>
                        <select class="form-control" id="sort-order" name="sort">
                            <option value="popularityu">Od najnowszego</option>
                            <option value="popularityd">Od najstarszego</option>
                            <option value="ocenyu">Oddział rosnąco</option>
                            <option value="ocenyd">Oddział malejąco</option>
                            <option value="cenau">Rola od najwyższej</option>
                            <option value="cenad">Rola od najniższej</option>
                        </select>
                        <button class="button-primary nav button" type="submit">Szukaj</button>
                    </form>
                </div>

                <div class="about-grid" style="max-width:100%">

                    <section class="card about-card about-card-wide">
                        <?php
                        echo "<table border=0 style='width:100%;text-align:center'><tr>
                        <td><strong>ID:</strong> $id_pracownika</td>
                        <td><strong>Imię:</strong> $imie</td>
                        <td><strong>Nazwisko:</strong> $nazwisko</td>
                        <td><strong>Oddział:</strong> $oddzial</td>
                        <td><strong>Rola:</strong> $rola</td>
                        <td>";  ?>
                        <button class="button-primary nav button" type="button" onclick="document.getElementById('show_employee').hidden = false;">Zarządzaj</button>
                        <?php echo "</td><td>" ?>
                        <?php 
                        echo "</td>
                        </td></tr><tr>
                        <td><strong>ID:</strong> $id_pracownika2</td>
                        <td><strong>Imię:</strong> $imie2</td>
                        <td><strong>Nazwisko:</strong> $nazwisko2</td>
                        <td><strong>Oddział:</strong> $oddzial2</td>
                        <td><strong>Rola:</strong> $rola2</td>
                        <td>";  ?>
                        <button class="button-primary nav button" type="button" onclick="document.getElementById('show_employee').hidden = false;">Zarządzaj</button>
                        <?php echo "</td><td>" ?>
                        <?php 
                        echo "</td>
                        "
                        ?>
                        <?php
                            for ($i = 0; $i < 15; $i++) {
                        echo "<tr>
                        <td><strong>ID:</strong> $kropki</td>
                        <td><strong>Imię:</strong> $kropki</td>
                        <td><strong>Nazwisko:</strong> $kropki</td>
                        <td><strong>Oddział:</strong> $kropki</td>
                        <td><strong>Rola:</strong> $kropki</td>
                        <td>";  ?>
                        <button class="button-primary nav button" type="button" onclick="document.getElementById('show_employee').hidden = false;">Zarządzaj</button>
                        <?php echo "</td><td>" ?>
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
        <div class="reservation-modal-backdrop" id="show_employee" hidden>
            <section class="reservation-modal" role="dialog" aria-modal="true" aria-labelledby="employee-modal-title">
                <h2 id="employee-modal-title"><?php echo $imie . " " . $nazwisko; ?></h2>
                <form class="employee-manage-fields">
                    <?php
                    echo "<table><tr>
                    <td><strong>ID:</strong></td><td>$id_pracownika</td></tr>
                    <tr><td><strong>Data urodzenia:</strong></td><td>$data_urodzenia</td></tr>
                    <tr><td><strong>Oddział:</strong></td><td>$oddzial</td></tr>
                    <tr><td><strong>Miejsce:</strong></td><td>$miejsce</td></tr>
                    <tr><td><strong>Pokój:</strong></td><td>$pokoj</td></tr>
                    </table>";
                    
                    ?>
                    <label class="form-field">
                        <span>Rola</span>
                        <select class="form-control" name="rola">
                            <option value="">Wszystkie role</option>
                            <option value="kierownik">Kierownik</option>
                            <option value="pracownik">Obsługa klienta</option>
                            <option value="ksiegowy">Księgowy</option>
                            <option value="kadry">Kadry</option>
                            <option value="mechanik">Mechanik</option>
                            <option value="admin">Administrator</option>
                        </select>
                    </label>
                    <button class="button-primary" type="button" onclick="window.location.href='employees.php'">Grafik pracownika</button>
                    <button class="button-primary" type="button" onclick="document.getElementById('show_employee').hidden = true;">Zamknij</button>
                </form>
            </section>
        </div>
    </main>
</body>
</html>
