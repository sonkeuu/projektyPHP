<!doctype html>
<html lang="pl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#101827">
    <title>Logowanie użytkownika — Wypożyczalnia Samochodów u Janusza</title>
    <link rel="stylesheet" href="../style_dark.css">
</head>
<body class="employee-login-body">
    <main class="employee-login-layout">
        <section class="banner employee-login-banner" aria-label="Wypożyczalnia Samochodów u Janusza">
            <div class="employee-login-brand">
                <p class="banner-label">Wypożyczalnia Samochodów u Janusza</p><br>
            </div>
        </section>

        <section class="employee-login-panel" aria-labelledby="employee-login-title">
            <div class="card employee-login-card">
                <p class="employee-login-eyebrow">Logowanie do systemu dla użytkownika</p>
                <h2 id="employee-login-title">Zaloguj się</h2>

                <form class="employee-login-form" action="login_user.php" method="post">
                    <label class="form-field">
                        <span>Adres e-mail</span>
                        <input class="form-control" type="email" name="email" autocomplete="username" placeholder="Wpisz e-mail" required>
                    </label>
                    <label class="form-field">
                        <span>Hasło</span>
                        <input class="form-control" type="password" name="password" autocomplete="current-password" placeholder="Wpisz hasło" required>
                    </label>
                    <button class="button-primary nav button" type="submit">Zaloguj się</button>
                    <div class="description" style="font-size: small;">W przypadku problemu z logowaniem, skontaktuj się z administratorem systemu
                    pod numerem: +48 000 000 000
                    </div>
                </form>
                <a class="employee-login-back" href="../index.php">Powrót na stronę główną</a>
            </div>
        </section>
    </main>
</body>
</html>



