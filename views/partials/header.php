<?php // views/partials/header.php ?>
<header class="header">
  <div class="container nav-container">
    <!-- Logo -->
    <div class="logo">
      <i class="fa-solid fa-book-open"></i> <span>Médiathèque</span>
    </div>

    <!-- Burger (checkbox hack) -->
    <input type="checkbox" id="nav-toggle" class="nav-toggle">
    <label for="nav-toggle" class="burger"><i class="fa-solid fa-bars"></i></label>

    <!-- Navigation -->
    <nav class="nav">
      <a href="<?= url() ?>">Accueil</a>
      <a href="<?= url('media') ?>">Catalogue</a>
    </nav>

    <!-- Boutons Auth -->
    <div class="auth-buttons">
      <?php if (is_logged_in()): ?>
        
        <?php if ($_SESSION['user_role'] === 'admin'|| $_SESSION['user_role'] === 'superadmin'): ?>
          <!-- Admin connecté -->
          <a class="btn btn-dark" href="<?= url('auth', true) ?>">
            <i class="fa-solid fa-gear"></i> Administration
          </a>
        <?php else: ?>
          <!-- Utilisateur normal connecté -->
          <a class="btn btn-light" href="<?= url('profil/index') ?>">
            <i class="fa-solid fa-user"></i> Mon compte
          </a>
        <?php endif; ?>

        <!-- Déconnexion pour tous les connectés -->
        <a class="btn btn-light" href="<?= url('auth/logout') ?>">
          <i class="fa-solid fa-right-from-bracket"></i> Déconnexion
        </a>

      <?php else: ?>
        <!-- Non connecté -->
        <a class="btn btn-light" href="<?= url('auth/login') ?>">
          <i class="fa-solid fa-right-to-bracket"></i> Se connecter
        </a>
        <a class="btn btn-dark" href="<?= url('auth/register') ?>">
          <i class="fa-solid fa-user-plus"></i> S'inscrire
        </a>
      <?php endif; ?>
    </div>
  </div>
</header>
