<div class="profile-section">
    <h2>Mes informations</h2>

    <form action="<?= url('profil/update') ?>" method="POST" enctype="multipart/form-data" class="profile-form">
        <input type="hidden" name="csrf" value="<?= esc($csrf ?? '') ?>">

        <!-- Nom -->
        <div class="form-group">
            <label for="fullname">Nom :</label>
            <input type="text" id="fullname" name="fullname" value="<?= esc($user['nom'] ?? '') ?>" required>
        </div>
       


             <!-- Prénom -->
        <div class="form-group">
            <label for="fullname">Prénom:</label>
            <input type="text" id="fullname" name="fullname" value="<?= esc($user['prenom'] ?? '') ?>" required>
        </div>
        

        <!-- Email -->
        <div class="form-group">
            <label for="email">Adresse email :</label>
            <input type="email" id="email" name="email" value="<?= esc($user['email'] ?? '') ?>" required>
        </div>

        <!-- Mot de passe -->
        <div class="form-group">
            <label for="password">Nouveau mot de passe :</label>
            <input type="password" id="password" name="password">
        </div>

        <button type="submit" class="btn">Mettre à jour</button>
    </form>
</div>