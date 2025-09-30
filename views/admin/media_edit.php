<form action="<?= url('admin/update_media', true) ?>" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?= esc($csrf) ?>">
    <input type="hidden" name="media_id" value="<?= $media['id'] ?>">

    <!-- Champs communs -->
    <label>Titre :</label>
    <input type="text" name="title" value="<?= esc($media['title']) ?>" required>

    <label>Genre :</label>
    <input type="text" name="genre" value="<?= esc($media['genre']) ?>">

    <label>Année :</label>
    <input type="number" name="year" value="<?= esc($media['year'] ?? '') ?>">

    <label>Stock :</label>
    <input type="number" name="stock" value="<?= esc($media['stock']) ?>" min="0">

    <!-- Image -->
    <label>Image de couverture :</label>
    <input type="file" name="cover_image">
    <?php if (!empty($media['cover_image'])): ?>
        <p>Image actuelle :</p>
        <img src="<?= url('file/cover/' . $media['cover_image']) ?>" alt="Cover" width="120">
    <?php endif; ?>

    <hr>

    <!-- Champs spécifiques par type -->
    <?php if ($media['type'] === 'book'): ?>
        <label>Auteur :</label>
        <input type="text" name="author" value="<?= esc($media['author'] ?? '') ?>">

        <label>ISBN :</label>
        <input type="text" name="isbn" value="<?= esc($media['isbn'] ?? '') ?>">

        <label>Nombre de pages :</label>
        <input type="number" name="pages" value="<?= esc($media['pages'] ?? '') ?>">

        <label>Résumé :</label>
        <textarea name="summary"><?= esc($media['summary'] ?? '') ?></textarea>

        <label>Année de publication :</label>
        <input type="number" name="publication_year" value="<?= esc($media['year'] ?? '') ?>">

    <?php elseif ($media['type'] === 'movie'): ?>
        <label>Réalisateur :</label>
        <input type="text" name="director" value="<?= esc($media['director'] ?? '') ?>">

        <label>Durée (minutes) :</label>
        <input type="number" name="duration" value="<?= esc($media['duration'] ?? '') ?>">

        <label>Synopsis :</label>
        <textarea name="synopsis"><?= esc($media['synopsis'] ?? '') ?></textarea>

        <label>Classification :</label>
        <input type="text" name="rating" value="<?= esc($media['rating'] ?? '') ?>">

    <?php elseif ($media['type'] === 'videogame'): ?>
        <label>Éditeur :</label>
        <input type="text" name="publisher" value="<?= esc($media['publisher'] ?? '') ?>">

        <label>Plateforme :</label>
        <input type="text" name="platform" value="<?= esc($media['platform'] ?? '') ?>">

        <label>Âge minimum requis :</label>
        <input type="number" name="min_age" value="<?= esc($media['min_age'] ?? '') ?>">

        <label>Description :</label>
        <textarea name="description"><?= esc($media['description'] ?? '') ?></textarea>
    <?php endif; ?>

    <br>
    <div class="form-actions">
        <button type="submit" class="btn-action">Enregistrer</button>
        <a href="<?= url('admin/medias', true) ?>" class="btn-action danger">Annuler</a>
    </div>

</form>