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
        // $widac = true;
        $widac = false;
        ?>

        <section class="content">

            <article class="about-page" style="max-width:100%">
                <div class="about-intro">
                    <p class="eyebrow">Menu administratora</p>
                    <h1>Słownik</h1>
                    <p class="about-lead"></p>
                </div>

                <form class="sort-toolbar" action="search.php" method="get">
                    <label class="sort-toolbar-label" for="sort-order">Wybierz tabelę</label>
                    <select class="form-control" id="sort-order" name="sort">
                        <option value="chose">--wybierz--</option>
                        <option value="popularityu">Kolory</option>
                        <option value="popularityd">Marki</option>
                        <option value="ocenyu">Lokalizacje</option>
                        <option value="ocenyd">Role</option>
                        <option value="cenau">Pakiety</option>
                        <option value="cenad">...</option>
                    </select>
                    <button class="button-primary nav button" type="submit">Szukaj</button>
                </form>
                <?php if($widac){ ?>
                <div class="about-grid" style="max-width:100%">

                    <section class="card about-card about-card-wide" style="width: 50%; margin-inline: auto;">
                        <p><strong>Tabela: Kolory</strong><br>
                        <?php
                        echo "<center><table border=0 style='width:100%;text-align:center'>
                        <tr><td><strong>ID:</strong></td><td><strong>Nazwa</strong></td><td><strong>Opcje</strong></td></tr>
                        <tr><td>1</td><td>czerwony</td><td>";?>
                        <button class="button-primary nav button" type="button" >Dezaktywuj</button>
                        <?php echo "</td></tr>
                        <tr><td>2</td><td>czarny</td><td>";?>
                        <button class="button-primary nav button" type="button" >Dezaktywuj</button>
                        <?php echo "</td></tr>
                        <tr><td>3</td><td>biały</td><td>";?>
                        <button class="button-primary nav button" type="button" >Dezaktywuj</button>
                        <?php echo "</td></tr>
                        <tr><td>4</td><td>szary</td><td>";?>
                        <button class="button-primary nav button" type="button" >Dezaktywuj</button>
                        <?php echo "</td></tr>
                        <tr><td>5</td><td>srebrny</td><td>";?>
                        <button class="button-primary nav button" type="button" >Dezaktywuj</button>
                        <?php echo "</td></tr>
                        <tr><td>6</td><td>miedziany</td><td>";?>
                        <button class="button-primary nav button" type="button" >Dezaktywuj</button>
                        <?php echo "</td></tr>
                        <tr><td>7</td><td>bordowy</td><td>";?>
                        <button class="button-primary nav button" type="button" >Dezaktywuj</button>
                        <?php echo "</td></tr>
                        </table></center>";?>
                    </p>
                    </section>
                </div>
                <form class="sort-toolbar" action="search.php" method="get">
                    <label class="form-field">
                        <input class="form-control" type="new" name="new" autocomplete="current-password" placeholder="">
                    </label>
                    <button class="button-primary nav button" type="submit">Dodaj</button>
                </form>
                <?php }?>
            </article>
        </section>
    </main>
</body>
</html>
