

<h2 class="form-title">Modifier mes informations</h2>

<!-- Flash messages -->
<?php if (!empty($_SESSION['flash'])): ?>
    <div class="flash-messages">
        <?php foreach ($_SESSION['flash'] as $type => $message): ?>
            <div class="flash <?= $type ?>"><?= esc($message) ?></div>
        <?php endforeach; ?>
        <?php unset($_SESSION['flash']); ?>
    </div>
<?php endif; ?>

<!-- Formulaire de profil -->
<form action="index.php?controller=admin&action=updateProfile" method="post" class="profile-form">
    <div class="form-group">
        <label for="prenom">Prénom</label>
        <input type="text" id="prenom" name="prenom" value="<?= esc($_SESSION['user']['prenom'] ?? '') ?>">
    </div>
    <div class="form-group">
        <label for="nom">Nom</label>
        <input type="text" id="nom" name="nom" value="<?= esc($_SESSION['user']['nom'] ?? '') ?>">
    </div>
    <div class="form-group">
        <label for="email">Adresse email</label>
        <input type="email" id="email" name="email" value="<?= esc($_SESSION['user']['email'] ?? '') ?>">
    </div>
    <div class="form-group">
        <label for="password">Nouveau mot de passe</label>
        <input type="password" id="password" name="password" placeholder="Laissez vide si inchangé">
    </div>
    <div class="actions">
        <button type="submit" class="btn-update">Mettre à jour</button>
    </div>
</form>
