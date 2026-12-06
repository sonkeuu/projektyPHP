<!doctype html>
<html lang="pl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#101827">
    <title>Kontakt — Wypożyczalnia Samochodów u Janusza</title>
    <link rel="stylesheet" href="../style_dark.css">
</head>
<body>
    <main>
        <?php include __DIR__ . '/topbar.php'; ?>
        <header class="banner" aria-label="Kontakt z wypożyczalnią">
            <h2 class="banner-label">Wypożyczalnia Samochodów u Janusza</h2>
        </header>
        <section class="content">
            <nav aria-label="Menu główne">
                <button type="button" onclick="window.location.href='../index.php'">Start</button>
                <button type="button" onclick="window.location.href='catalog.php'">Katalog</button>
                <button type="button" onclick="window.location.href='about.php'">O stronie</button>
                <button type="button" onclick="window.location.href='contact.php'" aria-current="page" class="active">Kontakt</button>
            </nav>

            <section class="contact-page">
                <div class="contact-heading">
                    <p class="eyebrow">Jesteśmy otwarci dla ciebie</p>
                    <h1>Skontaktuj się <span>z wypożyczalnią.</span></h1>
                    <p class="about-lead">Jeżeli masz pytanie lub chciałbyś się z nami spotkać, 
                        to poniżej znajdziesz wszystkie niezbędne dane kontaktowe do naszej firmy.</p>
                </div>

                <div class="contact-grid">
                    <article class="card contact-card contact-card-main">
                        <p class="eyebrow">Napisz lub zadzwoń</p>
                        <h2>Dane kontaktowe</h2>
                        <dl>
                            <div><dt>Telefon</dt><dd><a href="tel:+48000000000">+48 000 000 000</a></dd></div>
                            <div><dt>E-mail</dt><dd><a href="mailto:wypozyczalnia_u_janusza@gmail.com">wypozyczalnia_u_janusza@gmail.com</a></dd></div>
                        </dl>
                    </article>
                    <article class="card contact-card">
                        <p class="eyebrow">Odwiedź nas</p>
                        <h2>Adres firmy</h2>
                        <address><strong>Wypożyczalnia Samochodów u Janusza</strong><br>ul. Przykładowa 10<br>44-100 Gliwice</address>
                        <p class="tax-id">NIP: <strong>000-000-00-00</strong></p>
                    </article>
                    <article class="card contact-card contact-hours">
                        <p class="eyebrow">Poniedziałek – niedziela</p>
                        <h2>Godziny otwarcia</h2>
                        <dl>
                            <div><dt>Poniedziałek – piątek</dt><dd>8:00 – 20:00</dd></div>
                            <div><dt>Sobota – niedziela</dt><dd>8:00 – 18:00</dd></div>
                        </dl>
                    </article>
                </div>
            </section>
        </section>
    </main>
</body>
</html>
