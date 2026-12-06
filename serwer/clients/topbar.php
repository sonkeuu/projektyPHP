<?php
$clientsPathPrefix = basename(dirname($_SERVER['SCRIPT_NAME'])) === 'clients' ? '' : 'clients/';
?>
<div class="top-bar">
    <div class="top-bar-actions" aria-label="Ustawienia konta">
        <button type="button" onclick="window.location.href='<?= $clientsPathPrefix ?>login_user.php'">Zaloguj</button>
        <button type="button" onclick="window.location.href='<?= $clientsPathPrefix ?>register_user.php'">Zarejestruj</button>
        <button type="button" onclick="window.location.href='<?= $clientsPathPrefix ?>settings.php'">Ustawienia</button>
        <button type="button" onclick="window.location.href='<?= $clientsPathPrefix ?>login_employee.php'">Pracownik</button>
    </div>
</div>
