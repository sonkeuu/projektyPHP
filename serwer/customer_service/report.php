<!doctype html>
<html lang="pl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#101827">
    <title>Zgłoszenia — Wypożyczalnia Samochodów u Janusza</title>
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
                    <p class="eyebrow">Zgłoszenie <?php echo $samochod; ?></p>
                    <p class="about-lead"></p>
                </div>

                <center><div class="about-grid" style="max-width:80%">
                    <section class="card about-card about-card-wide">
                        <form class="report-form" method="post" enctype="multipart/form-data">
                        <?php echo "<table class='report-outer-table' border=0><tr>
                        <td style='width: 50%;'>";
                        echo "
                        <table border=0 style='width:100%;text-align:start'><tr>
                        <td><strong>Numer rezerwacji:</strong>"; ?>
                                <label class="form-field search-field" style="width:70%">
                                    <input class="form-control" type="text" name="data_od">
                                </label>
                        <?php echo "</td></tr><tr>
                        <td><br><strong>Numer rejestracyjny pojazdu:</strong>"; ?>
                        <label class="form-field search-field" style="width:70%">
                                    <input class="form-control" type="text" name="data_od">
                                </label>
                        <?php echo "</td></tr><tr>
                        <td><br><strong>Data zdarzenia:</strong>"; ?>
                                <label class="form-field search-field" style="width:70%">
                                    <input class="form-control" type="date" name="data_od">
                                </label>
                        <?php echo "</td></tr><tr>
                        <td><br><strong>Godzina zdarzenia:</strong>"; ?>
                                <label class="form-field search-field" style="width:70%">
                                    <input class="form-control" type="text" name="data_od">
                                </label>

                        <?php echo "</td></tr><tr>
                        <td><br><strong>Miejsce zdarzenia:</strong>"; ?>
                                <label class="form-field search-field" style="width:70%">
                                    <input class="form-control" type="text" name="data_od">
                                </label>
                                
                        <?php echo "</td></tr><tr>
                        <td><br><strong>Załączniki dodatkowe:</strong>
                        "; ?>
                        <label class="form-field search-field" style="width:70%">
                                    <input class="form-control report-file-input" type="file" name="zalaczniki[]" accept="image/*,.pdf" multiple>
                                </label>
                        <?php
                        echo "<tr>
                        </table>
                        </td><td>
                        <table border=0 style='width:100%;text-align:start'><tr>

                        <td><br><strong>Osoba zgłaszająca:</strong>"; ?>
                                <label class="form-field search-field" style="width:70%">
                                    <input class="form-control" type="text" name="data_od">
                                </label>
                                
                        <?php echo "</td></tr><tr>
                        <td><br><strong>Kierowca:</strong>"; ?>
                                <label class="form-field search-field" style="width:70%">
                                    <input class="form-control" type="text" name="data_od">
                                </label>
                                
                        <?php echo "</td></tr><tr>
                        <td><br><strong>Czy pojazd może kontynuować jazdę:</strong>"; ?>
                                <label class="form-field search-field report-field" style="width:70%">
                                    <select class="form-control" name="pojazd_moze_jechac">
                                        <option value="" selected disabled>Wybierz odpowiedź</option>
                                        <option value="tak">Tak</option>
                                        <option value="nie">Nie</option>
                                    </select>
                                </label>
                                
                        <?php echo "</td></tr><tr>
                        <td><br><strong>Opis zdarzenia:</strong>"; ?>
                                <label class="form-field search-field report-field" style="width:70%">
                                    <textarea class="form-control report-description" name="opis_zdarzenia" rows="6" placeholder=""></textarea>
                                </label>
                                
                        <?php 
                        
                        echo "
                        </td></tr>
                        ";
                        echo "
                        </td></tr>  
                        <tr><td>"; ?>
                        <br><button class="button-primary nav button" type="button" onclick="document.getElementById('<?= $modalId ?>').hidden = false;">Zgłoś</button>
                        <?php echo "</td></tr>  
                        </table>                  
                        </td></tr></table>";
                        ?>
                        </form>
                    
                    </p>
                    <br>
                        <!-- <button class="button-primary nav button" type="button" onclick="window.location.href='reservations.php'">Powrót</button> -->
                    </section>
                </div></center>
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
                <h2 id="reservation-error-title">Zgłoszenie zostało przesłane do rozpatrzenia</h2>
                <p><strong>Numer zgłoszenia:</strong> <?= htmlspecialchars($rezerwacja, ENT_QUOTES, 'UTF-8') ?></p>
                <button class="button-primary" type="button" onclick="document.getElementById('reservation-passed').hidden = true;">Zamknij</button>
            </section>
        </div>
    <?php endif; ?>
</body>
</html>
