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
        $klient = 'Jan Kowalski';
        $kierowca = 'Jan Kowalski';
        $dodatkowy_kierowca = 'Nie dotyczy';
        $numer_dowodu = 'ABC123456';
        $numer_prawa_jazdy = 'XYZ987654';
        $status = 'Oczekująca';
        $pakiet = 'Comfort';
        $kaucja = 1000;
        $cena = 5000;
        $suma = $kaucja + $cena;
        $dodatkowe_uslugi = 'Fotelik (+80zł)';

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
                        <p><h2>Rezerwacja numer: <?php echo $rezerwacja; ?></h2><br>
                        <?php echo "<table border=0 style='width:100%;text-align:start;vertical-align: top'><tr><td style='width: 40%;'>"; ?>
                        <section class="card about-card about-card" style="max-width: 90%;">
                        <div class="description">Zdjęcie samochodu<br><br><br><br><br><br></div >
                        </section >
                        <?php
                        echo "</td><td>";

                        echo "
                        <table border=0 style='width:100%;text-align:start'><tr>
                        <td><strong>Samochód:</strong> $samochod</td></tr><tr>
                        <td><strong>Termin realizacji:</strong> $termin_od - $termin_do</td></tr><tr>
                        <td><strong>Oddziały:</strong> $oddzial_wyp -> $oddzial_odd<br><br></td></tr><tr>
                        <td><strong>Klient:</strong> $klient</td></tr><tr>
                        <td><strong>Kierowca:</strong> $kierowca</td></tr><tr>
                        <td><strong>Dodatkowy kierowca:</strong> $dodatkowy_kierowca</td></tr>
                        </table>


                        </td><td>

                        <table border=0 style='width:100%;text-align:start'><tr>
                        <td><strong>Nr dowodu:</strong> $numer_dowodu</td></tr><tr>
                        <td><strong>Nr prawа jazdy:</strong> $numer_prawa_jazdy<br><br></td></tr><tr>
                        <td><strong>Pakiet:</strong> $pakiet</td></tr><tr>
                        <td><strong>Dodatkowe usługi:</strong> $dodatkowe_uslugi</td></tr>  
                        <td><strong>Kaucja:</strong> $kaucja zł<br></td></tr><tr>
                        <td><strong>Cena:</strong> $cena zł<br><br></td></tr>  
                        <td><h2>Koszt: $suma zł</h2></td></tr> 
                        </table>                  
                        
                        </td></tr></table>";
                        
                        ?>
                    
                    </p>
                    <br><div style="text-align: center;">
                        <button class="button-primary nav button" type="button" onclick="window.location.href='reservations.php'">Powrót</button>
                        <button class="button-primary nav button" type="button" onclick="window.location.href='reservations.php'">Edytuj rezerwację</button>
                        <button class="button-primary nav button" type="button" onclick="window.location.href='reservations.php'">Zrezygnuj</button>
                    </div>
                    </section>
                </div>
            </article>
        </section>
    </main>
</body>
</html>
