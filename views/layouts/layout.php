<?php // views/layouts/layout.php 
?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= isset($title) ? esc($title) . ' - ' . APP_NAME : APP_NAME ?></title>

  <!-- CSS global -->
  <link rel="stylesheet" href="<?= url('assets/css/style.css') ?>">

  <!-- CSS spécifique aux pages -->
  <?php if (isset($title)): ?>
    <link rel="stylesheet" href="<?= url('assets/css/home.css') ?>">
    <link rel="stylesheet" href="<?= url('assets/css/media.css') ?>">
    <link rel="stylesheet" href="<?= url('assets/css/auth.css') ?>">
  <?php endif; ?>

  <!-- Font Awesome pour les icônes -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
  <?php include __DIR__ . '/../partials/header.php'; ?>

  <main class="main-content">
    <?php flash_messages(); ?>
    <?= $content ?? '' ?>
  </main>

  <?php include __DIR__ . '/../partials/footer.php'; ?>

  <script src="<?= url('assets/js/app.js') ?>"></script>
</body>
</html>
