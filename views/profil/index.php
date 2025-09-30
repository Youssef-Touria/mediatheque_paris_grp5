<?php
// Variables attendues: $title, $user (id, name, email, avatar), $csrf, $flash
$section = $_GET['section'] ?? 'info'; // section par défaut = infos
?>
<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <title><?= isset($title) ? esc($title) : 'Mon profil' ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="<?= url('assets/css/profil.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>

<body>
    <div class="container">
        <h1>Mon profil</h1>

        <?php if (!empty($flash) && is_array($flash)): ?>
            <div class="flash <?= $flash['type'] === 'success' ? 'ok' : 'err' ?>">
                <?php foreach (($flash['messages'] ?? []) as $m): ?>
                    <div><?= esc($m) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Navigation -->
        <div class="profile-nav">
            <a href="<?= url('profil/?section=info') ?>" class="btn nav-btn <?= $section === 'info' ? 'active' : '' ?>">
                <i class="fa-solid fa-user"></i> Infos
            </a>
            <a href="<?= url('profil/?section=loans') ?>" class="btn nav-btn <?= $section === 'loans' ? 'active' : '' ?>">
                <i class="fa-solid fa-book"></i> Mes emprunts
            </a>
            <a href="<?= url('profil/?section=history') ?>" class="btn nav-btn <?= $section === 'history' ? 'active' : '' ?>">
                <i class="fa-solid fa-clock-rotate-left"></i> Historique
            </a>
            <a href="<?= url('media') ?>" class="btn return"><i class="fa-solid fa-arrow-left"></i> Retour au catalogue</a>
        </div>

        <!-- Contenu dynamique -->
        <div class="profile-content">
            <?php
                if ($section === 'loans') {
                    include __DIR__ . '/partials/loans.php';
                } elseif ($section === 'history') {
                    include __DIR__ . '/partials/history.php';
                } else {
                    include __DIR__ . '/partials/info.php';
                }
            ?>
        </div>
    </div>
</body>

</html>
