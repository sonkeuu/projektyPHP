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
    <main>
        <?php include __DIR__ . '/topbar.php'; 
        // $powodBledu = 'Nie udało się potwierdzić dostępności samochodu w wybranym terminie.';
        $powodBledu = '';
        $modalId = $powodBledu !== '' ? 'reservation-error' : 'reservation-passed';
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
            <article class="about-page" style="max-width:100%">
                <div class="about-intro">
                    <p class="eyebrow">Dodawanie nowego pojazdu</p>
                    <p class="about-lead"></p>
                </div>

                <div class="about-grid" style="max-width:100%">
                    <section class="card about-card about-card-wide">
                        <?php echo "<table border=0 style='width:100%;text-align:start'><tr><td style='width: 40%;'>"; ?>
                        <section class="card about-card about-card" style="max-width: 90%;">
                        <div class="description">-> Wgraj zdjęcie samochodu<br><br><br><br><br><br></div >
                        </section >
                        <?php
                        echo "</td><td>";

                        echo "
                        <table border=0 style='width:100%;text-align:start'><tr>
                        <td><strong>Marka:</strong>"; ?>
                                <label class="form-field search-field" style="width:70%">
                                    <select class="form-control" name="kategoria">
                                        <option value="toyota">Toyota</option>
                                        <option value="mazda">Mazda</option>
                                        <option value="inna">...</option>
                                    </select>
                                </label>
                        <?php echo "</td></tr><tr>
                        <td><br><strong>Model:</strong>"; ?>
                                <label class="form-field search-field" style="width:70%">
                                    <input class="form-control" type="text" name="data_od">
                                </label>
                        <?php echo "</td></tr><tr>
                        <td><br><strong>Numer rejestracyjny:</strong>"; ?>
                                <label class="form-field search-field" style="width:70%">
                                    <input class="form-control" type="text" name="data_od">
                                </label>
                        <?php echo "</td></tr><tr>
                        <td><br><strong>Data produkcji:</strong>"; ?>
                                <label class="form-field search-field" style="width:70%">
                                    <input class="form-control" type="date" name="data_od">
                                </label>
                        <?php echo "</td></tr><tr>
                        <td><br><strong>Paliwo:</strong>"; ?>
                                <label class="form-field search-field" style="width:70%">
                                    <select class="form-control" name="kategoria">
                                        <option value="diesel">Diesel</option>
                                        <option value="bezyna1">E95</option>
                                        <option value="bezyna2">E98</option>
                                    </select>
                                </label>                                
                        <?php
                        echo "
                        </td></tr>
                        <td><br><strong>Klasa pojazdu:</strong>
                        "; ?>
                        <label class="form-field search-field" style="width:70%">
                                    <select class="form-control" name="kategoria">
                                        <option value="a">A</option>
                                        <option value="b">B</option>
                                        <option value="c">C</option>
                                    </select>
                                </label>
                        <?php
                        echo "<tr>
                        </table>
                        </td><td>
                        <table border=0 style='width:100%;text-align:start'><tr>

                        <td><br><strong>Skrzynia biegów:</strong>"; ?>
                            <label class="form-field search-field" style="width:70%">
                                <select class="form-control" name="kategoria">
                                    <option value="a">Manualna</option>
                                    <option value="b">automatyczna</option>
                                    <option value="c">...</option>
                                </select>
                            </label>
                                
                        <?php echo "</td></tr><tr>
                        <td><br><strong>Kolor:</strong>"; ?>
                            <label class="form-field search-field" style="width:70%">
                                <select class="form-control" name="kategoria">
                                    <option value="a">Czerwony</option>
                                    <option value="b">Czarny</option>
                                    <option value="c">...</option>
                                </select>
                            </label>
                                
                        <?php echo "</td></tr><tr>
                        <td><br><strong>Przebieg:</strong>"; ?>
                                <label class="form-field search-field" style="width:70%">
                                    <input class="form-control" type="text" name="data_od">
                                </label>
                                
                        <?php echo "</td></tr><tr>
                        <td><br><strong>Cena za dobę:</strong>"; ?>
                                <label class="form-field search-field" style="width:70%">
                                    <input class="form-control" type="text" name="data_od">
                                </label>

                        <?php echo "</td></tr><tr>
                        <td><br><strong>Kaucja:</strong>"; ?>
                                <label class="form-field search-field" style="width:70%">
                                    <input class="form-control" type="text" name="data_od">
                                </label>
                                
                        <?php echo "</td></tr><tr>
                        <td><br><strong>Status:</strong>
                        "; ?>
                            <label class="form-field search-field" style="width:70%">
                                <select class="form-control" name="kategoria">
                                    <option value="a">Dostepne</option>
                                    <option value="b">Wypożyczone</option>
                                    <option value="c">...</option>
                                </select>
                            </label>
                        <?php
                        
                        echo "
                        </td></tr>
                        ";
                        echo "
                        </td></tr><td><br></td>  
                        <tr><td>"; ?>
                        <button class="button-primary nav button" type="button" onclick="document.getElementById('<?= $modalId ?>').hidden = false;">Dodaj do floty</button>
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

    <?php if ($powodBledu !== ''): ?>
        <div class="reservation-modal-backdrop" id="reservation-error" hidden>
            <section class="reservation-modal" role="alertdialog" aria-modal="true" aria-labelledby="reservation-error-title">
                <h2 id="reservation-error-title">Dodawanie nie powiodło się</h2>
                <p><strong>Powód:</strong> <?= htmlspecialchars($powodBledu, ENT_QUOTES, 'UTF-8') ?></p>
                <button class="button-primary" type="button" onclick="document.getElementById('reservation-error').hidden = true;">Zamknij</button>
            </section>
        </div>
    <?php else: ?>
        <div class="reservation-modal-backdrop" id="reservation-passed" hidden>
            <section class="reservation-modal" role="alertdialog" aria-modal="true" aria-labelledby="reservation-error-title">
                <h2 id="reservation-error-title">Dodawanie zakończone</h2>
                <p>Samochód został pomyślnie dodany do floty</p>
                <button class="button-primary" type="button" onclick="document.getElementById('reservation-passed').hidden = true;">Zamknij</button>
            </section>
        </div>
    <?php endif; ?>
</body>
</html>
