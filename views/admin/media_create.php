<form action="<?= url('admin/media_store', true) ?>" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?= esc($csrf) ?>">

    <!-- Champs communs -->
    <label>Titre :</label>
    <input type="text" name="title" required>

    <label>Type :</label>
    <select name="type" required>
        <option value="">-- Sélectionnez --</option>
        <option value="book">Livre</option>
        <option value="movie">Film</option>
        <option value="videogame">Jeu vidéo</option>
    </select>

    <label>Genre :</label>
    <input type="text" name="genre">

    <label>Année :</label>
    <input type="number" name="year">

    <label>Stock :</label>
    <input type="number" name="stock" min="0" value="1">

    <!-- Image -->
    <label>Image de couverture :</label>
    <input type="file" name="image">

    <hr>

    <!-- Champs spécifiques Livres -->
    <fieldset>
        <legend>Champs Livre</legend>
        <label>Auteur :</label>
        <input type="text" name="author">

        <label>ISBN :</label>
        <input type="text" name="isbn">

        <label>Nombre de pages :</label>
        <input type="number" name="pages">

        <label>Résumé :</label>
        <textarea name="summary"></textarea>
    </fieldset>

    <!-- Champs spécifiques Films -->
    <fieldset>
        <legend>Champs Film</legend>
        <label>Réalisateur :</label>
        <input type="text" name="director">

        <label>Durée (minutes) :</label>
        <input type="number" name="duration">

        <label>Synopsis :</label>
        <textarea name="synopsis"></textarea>

        <label>Classification :</label>
        <input type="radio" name="rating" value="general" checked> Tous publics
        <input type="radio" name="rating" value="-12"> 12+
        <input type="radio" name="rating" value="-16"> 16+
        <input type="radio" name="rating" value="-18"> 18+
    </fieldset>

    <!-- Champs spécifiques Jeux vidéo -->
    <fieldset>
        <legend>Champs Jeu Vidéo</legend>
        <label>Éditeur :</label>
        <input type="text" name="publisher">

        <label>Plateforme :</label>
        <input type="text" name="platform">

        <label>Âge minimum requis :</label>
        <input type="number" name="min_age">

        <label>Description :</label>
        <textarea name="description"></textarea>
    </fieldset>

    <br>
    <div class="form-actions">
        <button type="submit" class="btn-action">Créer</button>
        <a href="<?= url('admin/medias', true) ?>" class="btn-action danger">Annuler</a>
    </div>
</form>