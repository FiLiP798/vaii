<?php
/** @var string $contentHTML */
/** @var \Framework\Auth\AppUser $user */
/** @var \Framework\Support\LinkGenerator $link */
?>
<!doctype html>
<html lang="sk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="mySkyLog – osobný denník letov.">
    <title>mySkyLog – Osobný denník letov</title>
    <link rel="stylesheet" href="<?= $link->asset('css/myskylog.css') ?>?v=20261205-profile-spacing">
    <script src="<?= $link->asset('js/flight-diary.js') ?>" defer></script>
</head>
<body>
<header class="site-header">
    <div class="header-inner">
        <a class="brand" href="<?= $link->url('home.index') ?>" aria-label="mySkyLog – úvod">
            <h1 class="brand-name">mySkyLog</h1>
            <p class="brand-subtitle">Osobný denník letov</p>
        </a>
        <?php $currentAction = $_GET['a'] ?? 'index'; $currentController = $_GET['c'] ?? 'home'; $isFlightSection = in_array($currentAction, ['flights', 'editFlight'], true); ?>
        <nav class="main-nav" aria-label="Hlavná navigácia">
            <?php if ($user->isLoggedIn()): ?>
            <a href="<?= $link->url('home.index') ?>" <?= $currentController === 'home' && $currentAction === 'index' ? 'aria-current="page"' : '' ?>>Prehľad</a>
            <a href="<?= $link->url('home.flights') ?>" <?= $isFlightSection ? 'aria-current="page"' : '' ?>>Môj denník letov</a>
            <a href="<?= $link->url('airports.index') ?>" <?= $currentController === 'airports' ? 'aria-current="page"' : '' ?>>Letiská</a>
            <a href="<?= $link->url('airlines.index') ?>" <?= $currentController === 'airlines' ? 'aria-current="page"' : '' ?>>Letecké spoločnosti</a>
            <a href="<?= $link->url('profiles.settings') ?>" <?= $currentController === 'profiles' && $currentAction === 'settings' ? 'aria-current="page"' : '' ?>>Môj profil</a>
            <?php endif; ?>
            <a href="<?= $link->url('profiles.index') ?>" <?= $currentController === 'profiles' && $currentAction === 'index' ? 'aria-current="page"' : '' ?>>Verejné profily</a>
        </nav>
        <div class="user-area"><?php if ($user->isLoggedIn()): ?><span class="avatar" aria-hidden="true"><?= htmlspecialchars(mb_strtoupper(mb_substr($user->getName(), 0, 1, 'UTF-8'), 'UTF-8'), ENT_QUOTES, 'UTF-8') ?></span><span><?= htmlspecialchars($user->getName(), ENT_QUOTES, 'UTF-8') ?></span><a href="<?= $link->url('auth.logout') ?>">Odhlásiť</a><?php else: ?><a href="<?= $link->url('auth.login') ?>">Prihlásiť</a><a href="<?= $link->url('auth.register') ?>">Registrácia</a><?php endif; ?></div>
    </div>
</header>
<main>
    <?= $contentHTML ?>
</main>
<footer class="site-footer">
    <div class="footer-inner"><strong>mySkyLog</strong><span>© <?= date('Y') ?> – mySkyLog. Všetky práva vyhradené.</span></div>
</footer>
</body>
</html>
