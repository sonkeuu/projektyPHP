<!doctype html>
<html lang="pl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#101827">
    <title>Rejestracja użytkownika — Wypożyczalnia Samochodów u Janusza</title>
    <link rel="stylesheet" href="../style_dark.css">
</head>
<body class="employee-login-body user-login-page">
    <main class="employee-login-layout">

        <section class="employee-login-panel" aria-labelledby="employee-login-title">
            <div class="card employee-login-card user-login-card">
                <p class="employee-login-eyebrow">Rejestracja do systemu dla użytkownika</p>
                <h2 id="employee-login-title">Zarejestruj się</h2>

                <form class="employee-login-form" action="login_user.php" method="post">
                    <label class="form-field">
                        <span>Imię</span>
                        <input class="form-control" type="text" name="first_name" autocomplete="given-name" placeholder="Wpisz imię" required>
                    </label>
                    <label class="form-field">
                        <span>Nazwisko</span>
                        <input class="form-control" type="text" name="last_name" autocomplete="family-name" placeholder="Wpisz nazwisko" required>
                    </label>
                    <label class="form-field">
                        <span>Adres e-mail</span>
                        <input class="form-control" type="email" name="email" autocomplete="username" placeholder="Wpisz e-mail" required>
                    </label>
                    <label class="form-field">
                        <span>Hasło</span>
                        <input class="form-control" type="password" name="password" autocomplete="current-password" placeholder="Wpisz hasło" required>
                    </label>
                    <label class="form-field">
                        <span>Powtórz hasło</span>
                        <input class="form-control" type="password" name="password2" autocomplete="current-password" placeholder="Powtórz hasło" required>
                    </label>
                    <label class="form-field">
                        <span>Numer prawa jazdy</span>
                        <input class="form-control" type="text" name="driving_license" autocomplete="current-password" placeholder="Wpisz numer prawa jazdy" required>
                    </label>
                    <label class="form-field">
                        <span>Numer dowodu osobistego</span>
                        <input class="form-control" type="text" name="id_card" autocomplete="current-password" placeholder="Wpisz numer dowodu osobistego" required>
                    </label>
                    <button class="button-primary nav button" type="submit">Utwórz konto</button>
                </form>
                <a class="employee-login-back" href="../index.php">Powrót na stronę główną</a>
            </div>
        </section>
    </main>
</body>
</html>



