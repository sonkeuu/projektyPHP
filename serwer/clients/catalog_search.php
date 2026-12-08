<!doctype html>
<html lang="pl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#101827">
    <title>O stronie — Wypożyczalnia Samochodów u Janusza</title>
    <link rel="stylesheet" href="../style_dark.css">

</head>
<body class="catalog-search-page">
    <main>
        <?php include __DIR__ . '/topbar.php'; ?>
        <section class="content">
            <nav aria-label="Menu główne">
                <button type="button" onclick="window.location.href='../index.php'">Start</button>
                <button type="button" onclick="window.location.href='catalog.php'" aria-current="page" class="active">Katalog</button>
                <button type="button" onclick="window.location.href='about.php'">O stronie</button>
                <button type="button" onclick="window.location.href='contact.php'">Kontakt</button>
            </nav>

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

                <form class="sort-toolbar" action="search.php" method="get">
                    <label class="sort-toolbar-label" for="sort-order">Sortowanie</label>
                    <select class="form-control" id="sort-order" name="sort">
                        <option value="popularityu">Popularność rosnąco</option>
                        <option value="popularityd">Popularność malejąco</option>
                        <option value="ocenyu">Oceny rosnąco</option>
                        <option value="ocenyd">Oceny malejąco</option>
                        <option value="cenau">Cena rosnąco</option>
                        <option value="cenad">Cena malejąco</option>
                    </select>
                    <button class="button-primary nav button" type="submit">Szukaj</button>
                </form>

                <div class="about-grid catalog-grid">
                    <section class="card about-card">
                        <h2>Tu będzie zdjęcie samochodu</h2><br><br><br>
                        <a class="description" href="details.php">Toyota Auris</a>
                    </section>
                    <section class="card about-card">
                        <h2>Tu będzie zdjęcie samochodu</h2><br><br><br>
                        <div class="description">Toyota Auris A6</div>
                    </section>
                    <section class="card about-card">
                        <h2>Tu będzie zdjęcie samochodu</h2><br><br><br>
                        <div class="description">Toyota Corolla</div>
                    </section>
                    <section class="card about-card">
                        <h2>Tu będzie zdjęcie samochodu</h2><br><br><br>
                        <div class="description">Toyota Corolla Combi</div>

                    </section>
                </div>

                <div class="about-grid catalog-grid">
                    <section class="card about-card">
                        <h2>Tu będzie zdjęcie samochodu</h2><br><br><br>
                        <div class="description">A tu jego opis marki</div>
                    </section>
                    <section class="card about-card">
                        <h2>Tu będzie zdjęcie samochodu</h2><br><br><br>
                        <div class="description">A tu jego opis marki</div>
                    </section>
                    <section class="card about-card">
                        <h2>Tu będzie zdjęcie samochodu</h2><br><br><br>
                        <div class="description">A tu jego opis marki</div>
                    </section>
                    <section class="card about-card">
                        <h2>Tu będzie zdjęcie samochodu</h2><br><br><br>
                        <div class="description">A tu jego opis marki</div>

                    </section>
                </div>


            <!-- <h1>Nazwa strony</h1> -->

        </section>
    </main>
</body>
</html>

