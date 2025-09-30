<div class="page-header">
    <div class="container">
        <h1><?= esc($title) ?></h1>
    </div>
</div>

<div class="container main-content">
    <?php if (empty($media)): ?>
        <div class="alert alert-warning">Aucun média trouvé.</div>
    <?php else: ?>
        <div class="media-card">
            <!-- Image -->
            <div class="media-image">
                <?php
                if (!empty($media['cover_image'])) {
                    $cover_url = url('file/cover/' . $media['cover_image'] . '?size=600');
                } else {
                    $default_images = [
                        'book' => 'default_book.jpg',
                        'movie' => 'default_movie.jpg',
                        'videogame' => 'default_videogame.jpg'
                    ];
                    $default = $default_images[$media['type']] ?? 'default.jpg';
                    $cover_url = url('assets/images/' . $default);
                }
                ?>
                <img src="<?= $cover_url ?>" alt="<?= esc($media['title']) ?>">
            </div>

            <!-- Infos -->
            <div class="media-info">
                <h2><?= esc($media['title']) ?></h2>

                <p><strong>Type :</strong>
                    <?= $media['type'] == 'book' ? 'Livre'
                        : ($media['type'] == 'movie' ? 'Film' : 'Jeu vidéo') ?>
                </p>

                <p><strong>Genre :</strong> <?= esc($media['genre']) ?></p>
                <p><strong>Année :</strong> <?= esc($media['year']) ?></p>

                <?php if ($media['type'] == 'book'): ?>
                    <p><strong>Auteur :</strong> <?= esc($media['author']) ?></p>
                    <p><strong>ISBN :</strong> <?= esc($media['isbn']) ?></p>
                    <p><strong>Pages :</strong> <?= esc($media['pages']) ?></p>
                    <p><strong>Résumé :</strong><br><?= nl2br(esc($media['summary'])) ?></p>
                <?php elseif ($media['type'] == 'movie'): ?>
                    <p><strong>Réalisateur :</strong> <?= esc($media['director']) ?></p>
                    <p><strong>Durée :</strong> <?= esc($media['duration']) ?> minutes</p>
                    <p><strong>Classification :</strong> <?= esc($media['rating']) ?></p>
                    <p><strong>Synopsis :</strong><br><?= nl2br(esc($media['synopsis'])) ?></p>
                <?php elseif ($media['type'] == 'videogame'): ?>
                    <p><strong>Éditeur :</strong> <?= esc($media['publisher']) ?></p>
                    <p><strong>Plateforme :</strong> <?= esc($media['platform']) ?></p>
                    <p><strong>Âge minimum :</strong> <?= esc($media['min_age']) ?>+</p>
                    <p><strong>Description :</strong><br><?= nl2br(esc($media['description'])) ?></p>
                <?php endif; ?>

                <p><strong>Disponibilité :</strong>
                    <?php if ($media['stock'] > 0): ?>
                        <span class="available"><?= $media['stock'] ?> disponible(s)</span>
                    <?php else: ?>
                        <span class="unavailable">Indisponible</span>
                    <?php endif; ?>
                </p>

                <div class="media-actions">
                    <?php if ($media['stock'] > 0 && is_logged_in()): ?>
                        <form method="POST" action="<?= url('loan/create') ?>" style="display:inline;">
                            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                            <input type="hidden" name="media_id" value="<?= $media['id'] ?>">
                            <button type="submit" class="btn btn-primary">Emprunter</button>
                        </form>
                    <?php endif; ?>

                    <a href="<?= url('media') ?>" class="btn btn-secondary">← Retour</a>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
