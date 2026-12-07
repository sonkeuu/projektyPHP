<!doctype html>
<html lang="pl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#101827">
    <title>Strona główna</title>
    <link rel="stylesheet" href="style_dark.css">
</head>
<body>
    <main>
        <?php include __DIR__ . '/clients/topbar.php'; ?>
        <header class="banner" aria-label="Banner strony">
            <h2 class="banner-label">Wypożyczalnia Samochodów u Janusza</h2>
        </header>
        <section class="content">
            <nav aria-label="Menu główne">
                <button type="button" onclick="window.location.href='index.php'" aria-current="page" class="active">Start</button>
                <button type="button" onclick="window.location.href='clients/catalog.php'">Katalog</button>
                <button type="button" onclick="window.location.href='clients/about.php'">O stronie</button>
                <button type="button" onclick="window.location.href='clients/contact.php'">Kontakt</button>
            </nav>

            <article class="about-page home-page">
                <div class="about-intro">
                    <p class="eyebrow">Wybierz samochód według własnych potrzeb i celu</p>
                    <h1>Wypożycz<span> u Janusza!</span></h1>
                </div>
                <div class="about-grid">
                    <section class="card about-card about-card-wide search-card" id="search">
                        <div class="search-heading">
                            <h2>Wyszukaj samochód</h2>
                        </div>
                        <form class="car-search" action="index.php#search" method="get">
                            <div class="search-fields">
                                <!-- <label class="form-field search-field">
                                    <span>Szukaj</span>
                                    <input class="form-control" type="search" name="fraza" placeholder="">
                                </label> -->
                                <label class="form-field search-field">
                                    <span>Miasto</span>
                                    <select class="form-control" name="kategoria">
                                        <option value="">Wszystkie miasta</option>
                                        <option value="katowice">Katowice</option>
                                        <option value="krakow">Kraków</option>
                                        <option value="gliwice">Gliwice</option>
                                    </select>
                                </label>
                                <label class="form-field search-field">
                                    <span>Kategoria</span>
                                    <select class="form-control" name="kategoria">
                                        <option value="">Wszystkie kategorie</option>
                                        <option value="osobowe">Osobowe</option>
                                        <option value="suv">SUV</option>
                                        <option value="dostawcze">Dostawcze</option>
                                    </select>
                                </label>
                                <label class="form-field search-field">
                                    <span>Marka</span>
                                    <select class="form-control" name="marka">
                                        <option value="">Wszystkie marki</option>
                                        <option value="toyota">Toyota</option>
                                        <option value="volkswagen">Volkswagen</option>
                                        <option value="ford">Ford</option>
                                        <option value="skoda">Škoda</option>
                                    </select>
                                </label>
                                <label class="form-field search-field">
                                    <span>Data od</span>
                                    <input class="form-control" type="date" name="data_od">
                                </label>
                                <label class="form-field search-field">
                                    <span>Data do</span>
                                    <input class="form-control" type="date" name="data_do">
                                </label>
                            </div><br>
                            <!-- <button class="button-primary nav button" type="submit">Szukaj</button> -->
                            <button type="button" class="button-primary nav button" onclick="window.location.href='clients/catalog_search.php'">Szukaj</button>
                        </form>
                    </section>
                </div>
            </article>

            <!-- <h1>Nazwa strony</h1> -->

        </section>
    </main>
</body>
</html>

