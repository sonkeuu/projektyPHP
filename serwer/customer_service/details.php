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
        // $powodBledu = 'Nie udało się potwierdzić dostępności samochodu w wybranym terminie.';
        $powodBledu = '';
        $modalId = $powodBledu !== '' ? 'reservation-error' : 'payment-modal';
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
                    <p class="eyebrow">Rezerwacja <?php echo $samochod; ?></p>
                    <p class="about-lead"></p>
                </div>

                <div class="about-grid" style="max-width:100%">
                    <section class="card about-card about-card-wide">
                        <?php echo "<table border=0 style='width:100%;text-align:start'><tr><td style='width: 40%;'>"; ?>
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
                        echo "</td></tr>
                        <td><br><strong>Dodatkowe usługi:</strong>
                        "; ?>
                        <label class="form-field search-field" style="width:70%">
                                    <input class="form-control" type="text" name="data_od">
                                </label>
                        <?php
                        echo "<tr>
                        </table>
                        </td><td>
                        <table border=0 style='width:100%;text-align:start'><tr>

                        <td><br><strong>Klient:</strong>"; ?>
                                <label class="form-field search-field" style="width:70%">
                                    <input class="form-control" type="text" name="data_od">
                                </label>
                                
                        <?php echo "</td></tr><tr>
                        <td><br><strong>Kierowca:</strong>"; ?>
                                <label class="form-field search-field" style="width:70%">
                                    <input class="form-control" type="text" name="data_od">
                                </label>
                                
                        <?php echo "</td></tr><tr>
                        <td><br><strong>Numer dowodu:</strong>"; ?>
                                <label class="form-field search-field" style="width:70%">
                                    <input class="form-control" type="text" name="data_od">
                                </label>
                                
                        <?php echo "</td></tr><tr>
                        <td><br><strong>Numer prawa jazdy:</strong>"; ?>
                                <label class="form-field search-field" style="width:70%">
                                    <input class="form-control" type="text" name="data_od">
                                </label>
                                
                        <?php echo "</td></tr><tr>
                        <td><br><strong>Dodatkowy kierowca:</strong>
                        "; ?>
                        <label class="form-field search-field" style="width:70%">
                                    <input class="form-control" type="text" name="data_od">
                                </label>
                        <?php
                        
                        echo "
                        </td></tr>
                        ";
                        echo "
                        </td></tr>  
                        <td><br><strong>Kaucja:</strong> $kaucja zł<br><br></td></tr><tr>
                        <td><h2>Cena: $cena zł</h2></td></tr>
                        <tr><td>"; ?>
                        <button class="button-primary nav button" type="button" onclick="document.getElementById('<?= $modalId ?>').hidden = false;">Zarezerwuj</button>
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
                <h2 id="reservation-error-title">Rezerwacja nie powiodła się</h2>
                <p><strong>Powód:</strong> <?= htmlspecialchars($powodBledu, ENT_QUOTES, 'UTF-8') ?></p>
                <button class="button-primary" type="button" onclick="document.getElementById('reservation-error').hidden = true;">Zamknij</button>
            </section>
        </div>
    <?php else: ?>
        <div class="reservation-modal-backdrop" id="payment-modal" hidden>
            <section class="reservation-modal payment-modal" role="dialog" aria-modal="true" aria-labelledby="payment-title">
                <header class="payment-modal-header">
                    <h2 id="payment-title">Płatność</h2>
                </header>

                <div class="payment-modal-columns">
                    <div class="payment-methods" role="group" aria-label="Wybierz metodę płatności">
                        <label class="payment-method">
                            <input type="radio" name="payment_method" value="blik" checked>
                            <span>BLIK</span>
                        </label>
                        <label class="payment-method">
                            <input type="radio" name="payment_method" value="card">
                            <span>Karta płatnicza</span>
                        </label>
                        <label class="payment-method">
                            <input type="radio" name="payment_method" value="odbior">
                            <span>Płatność gotówką</span>
                        </label>
                    </div>

                    <aside class="payment-transaction">
                        <h3>Dane transakcji</h3>
                        <dl>
                            <div><dt>Samochód</dt><dd><?= htmlspecialchars($samochod, ENT_QUOTES, 'UTF-8') ?></dd></div>
                            <div><dt>Termin</dt><dd><?= htmlspecialchars($termin_od . ' – ' . $termin_do, ENT_QUOTES, 'UTF-8') ?></dd></div>
                            <!-- <div><dt>Oddział</dt><dd><?= htmlspecialchars($oddzial_wyp, ENT_QUOTES, 'UTF-8') ?></dd></div> -->
                             <div><dt>Oddział</dt><dd><?= htmlspecialchars($oddzial_wyp, ENT_QUOTES, 'UTF-8') ?> -> <?= htmlspecialchars($oddzial_odd, ENT_QUOTES, 'UTF-8') ?></dd></div>
                            <div><dt>Kaucja</dt><dd><?= htmlspecialchars($kaucja, ENT_QUOTES, 'UTF-8') ?> zł</dd></div>
                            <div><dt>Cena</dt><dd><?= htmlspecialchars($cena, ENT_QUOTES, 'UTF-8') ?> zł</dd></div>
                            <div class="payment-total"><dt>Suma do zapłaty</dt><dd><?= htmlspecialchars($suma, ENT_QUOTES, 'UTF-8') ?> zł</dd></div>
                        </dl>
                    </aside>
                </div>

                <footer class="payment-modal-actions">
                    <button class="payment-close" type="button" onclick="document.getElementById('payment-modal').hidden = true;">Zamknij</button>
                    <!-- <button class="button-primary" type="button">Potwierdź</button> -->
                    <button class="button-primary" type="button" onclick="document.getElementById('reservation-passed').hidden = false;document.getElementById('payment-modal').hidden = true;">Potwierdź</button>
                </footer>
            </section>
        </div>
        <div class="reservation-modal-backdrop" id="reservation-passed" hidden>
            <section class="reservation-modal" role="alertdialog" aria-modal="true" aria-labelledby="reservation-error-title">
                <h2 id="reservation-error-title">Rezerwacja potwierdzona</h2>
                <p><strong>Numer rezerwacji:</strong> <?= htmlspecialchars($rezerwacja, ENT_QUOTES, 'UTF-8') ?></p>
                <button class="button-primary" type="button" onclick="document.getElementById('reservation-passed').hidden = true;">Zamknij</button>
            </section>
        </div>
    <?php endif; ?>
</body>
</html>
