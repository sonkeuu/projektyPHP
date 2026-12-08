<?php
$clientsPathPrefix = basename(dirname($_SERVER['SCRIPT_NAME'] ?? '')) === 'customer_service' ? '' : 'customer_service/';
// $user = $user ?? '';
$user ='Janusz';

if ($user === '') {
    $accountLabel = 'Zaloguj';
    $accountUrl = $clientsPathPrefix . 'login_user.php';
    $secondaryLabel = 'Zarejestruj';
    $secondaryUrl = $clientsPathPrefix . 'register.php';
    $employeeLabel = 'Pracownik';
    $employeeUrl = $clientsPathPrefix . 'login_employee.php';
} else {
    $accountLabel = 'Moje konto';
    $accountUrl = $clientsPathPrefix . 'my_account.php';
    $secondaryLabel = 'Powiadomienia';
    $secondaryUrl = $clientsPathPrefix . 'notifications.php';
    $employeeLabel = 'Wyloguj';
    $employeeUrl = $clientsPathPrefix . 'logout.php';
}
?>

<div class="top-bar">
    <?php if ($user !== ''): ?>
        <div class="top-bar-user">
            Zalogowano jako: <?= htmlspecialchars($user, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>
    <div class="top-bar-actions" aria-label="Ustawienia konta">
        <button type="button" onclick="window.location.href='<?= htmlspecialchars($accountUrl, ENT_QUOTES, 'UTF-8') ?>'">
            <?= htmlspecialchars($accountLabel, ENT_QUOTES, 'UTF-8') ?>
        </button>
        <button type="button" onclick="window.location.href='<?= htmlspecialchars($clientsPathPrefix . 'main_panel.php', ENT_QUOTES, 'UTF-8') ?>'">
            Panel
        </button>
        <button type="button" onclick="window.location.href='<?= htmlspecialchars($secondaryUrl, ENT_QUOTES, 'UTF-8') ?>'">
            <?= htmlspecialchars($secondaryLabel, ENT_QUOTES, 'UTF-8') ?>
        </button>
        <button type="button" onclick="window.location.href='<?= htmlspecialchars($clientsPathPrefix . 'settings.php', ENT_QUOTES, 'UTF-8') ?>'">
            Ustawienia
        </button>
        <button type="button" onclick="window.location.href='<?= htmlspecialchars($employeeUrl, ENT_QUOTES, 'UTF-8') ?>'">
            <?= htmlspecialchars($employeeLabel, ENT_QUOTES, 'UTF-8') ?>
        </button>
    </div>
</div>
