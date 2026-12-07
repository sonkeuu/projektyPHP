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
        $klient = 'Jan Kowalski';
        $kierowca = 'Jan Kowalski';
        $dodatkowy_kierowca = 'Nie dotyczy';
        $numer_dowodu = 'ABC123456';
        $numer_prawa_jazdy = 'XYZ987654';
        $status = 'Oczekująca';
        $pakiet = 'Comfort';
        $kaucja = '1000 zł';
        $cena = '5000 zł';
        $dodatkowe_uslugi = 'Nie dotyczy';

        ?>

        <section class="content">
            <nav aria-label="Menu główne">
                <button type="button" onclick="window.location.href='../index.php'">Powrót do strony głównej</button>
            </nav>

            <article class="about-page" style="max-width:100%">
                <div class="about-intro">
                    <p class="eyebrow">Rezerwacja <?php echo $samochod; ?></p>
                    <p class="about-lead"></p>
                </div>

                <div class="about-grid" style="max-width:100%">
                    <section class="card about-card about-card-wide">
                        <?php echo "<table border=0 style='width:100%;text-align:start;vertical-align: top'><tr><td style='width: 40%;'>"; ?>
                        <section class="card about-card about-card" style="max-width: 90%;">
                        <div class="description">Zdjęcie samochodu<br><br><br><br><br><br></div >
                        </section >
                        <?php
                        echo "</td><td>";

                        echo "
                        <table border=0 style='width:100%;text-align:start'><tr>
                        <td><strong>Oddział wypożyczenia:</strong>"; ?>
                                <label class="form-field search-field" style="width:70%">
                                    <select class="form-control" name="kategoria">
                                        <option value="katowice">Katowice</option>
                                        <option value="krakow">Kraków</option>
                                        <option value="gliwice">Gliwice</option>
                                    </select>
                                </label>
                        <?php echo "</td></tr><tr>
                        <td><br><strong>Oddział zwrotu:</strong>"; ?>
                                <label class="form-field search-field" style="width:70%">
                                    <select class="form-control" name="kategoria">
                                        <option value="katowice">Katowice</option>
                                        <option value="krakow">Kraków</option>
                                        <option value="gliwice">Gliwice</option>
                                    </select>
                                </label>
                        <?php echo "</td></tr><tr>
                        <td><br><strong>Termin wypożyczenia:</strong>"; ?>
                                <label class="form-field search-field" style="width:70%">
                                    <input class="form-control" type="date" name="data_od">
                                </label>

                        <?php echo "</td></tr><tr>
                        <td><br><strong>Termin zwrotu:</strong>"; ?>
                                <label class="form-field search-field" style="width:70%">
                                    <input class="form-control" type="date" name="data_od">
                                </label>
                                
                        <?php
                        echo "
                        </td></tr>
                        <td><br><strong>Pakiet:</strong>
                        "; ?>
                        <label class="form-field search-field" style="width:70%">
                                    <select class="form-control" name="kategoria">
                                        <option value="katowice">Simple</option>
                                        <option value="krakow">Comfort</option>
                                        <option value="gliwice">Full</option>
                                    </select>
                                </label>
                        <?php
                        echo "</td></tr><tr>
                        </table>
                        </td><td>
                        <table border=0 style='width:100%;text-align:start'><tr>
                        <td><strong>Klient:</strong> $klient</td></tr><tr>
                        <td><strong>Kierowca:</strong> $kierowca</td></tr><tr>
                        <td><strong>Nr dowodu:</strong> $numer_dowodu</td></tr><tr>
                        <td><strong>Nr prawа jazdy:</strong> $numer_prawa_jazdy<br><br></td></tr><tr>
                        <td><strong>Dodatkowy kierowca:</strong>
                        "; ?>
                        <label class="form-field search-field" style="width:70%">
                                    <input class="form-control" type="text" name="data_od">
                                </label>
                        <?php
                        
                        echo "
                        </td></tr>
                        <td><br><strong>Dodatkowe usługi:</strong>
                        "; ?>
                        <label class="form-field search-field" style="width:70%">
                                    <input class="form-control" type="text" name="data_od">
                                </label>
                        <?php
                        echo "
                        </td></tr>  
                        <td><br><strong>Kaucja:</strong> $kaucja<br><br></td></tr><tr>
                        <td><h2>Cena: $cena</h2></td></tr>
                        <tr><td>"; ?>
                        <button class="button-primary nav button" type="button" onclick="window.location.href='reservations.php'">Zarezerwuj</button>
                        <?php echo "</td></tr>  
                        </table>                  
                        </td></tr></table>";
                        ?>
                    
                    </p>
                    <br>
                        <!-- <button class="button-primary nav button" type="button" onclick="window.location.href='reservations.php'">Powrót</button> -->
                    </section>
                </div>
            </article>
        </section>
    </main>
</body>
</html>
