<main class="catalogue">

    <!-- Titre Catalogue -->
    <h1 class="catalogue-title">Catalogue</h1>

    <!-- Barre de recherche -->
    <?php include_partial('search_bar' ,$query); ?>

    <!-- Résultats trouvés (uniquement si recherche) -->
    <?php if (isset($content) && $count > 0): ?>
        <p class="results-count">
            <?= $count ?> média<?= $count > 1 ? 's' : '' ?> trouvé<?= $count > 1 ? 's' : '' ?>
            <?php if (!empty($query['search_text'])): ?>
                pour « <?= esc($query['search_text']) ?> »
            <?php endif; ?>
        </p>
    <?php endif; ?>

    <!-- Catalogue -->
    <section class="features">
        <div class="container">

            <div class="features-grid">
                <?php if (!empty($content)): ?>
                    <?php foreach ($content as $media): ?>
                        <?php
                        // Gestion fallback images
                        if (!empty($media['cover_image'])) {
                            $cover_url = url('file/cover/' . $media['cover_image'] . '?size=300');
                        } else {
                            $default_images = [
                                'book' => 'default_book.jpg',
                                'movie' => 'default_movie.jpg',
                                'videogame' => 'default_videogame.jpg'
                            ];
                            $default = $default_images[$media['type']] ?? 'default.jpg';
                            $cover_url = url('assets/images/' . $default);
                        }

                        // Auteur / Réalisateur / Éditeur
                        $meta = '';
                        if ($media['type'] === 'book' && !empty($media['author'])) {
                            $meta = $media['author'];
                        } elseif ($media['type'] === 'movie' && !empty($media['director'])) {
                            $meta = $media['director'];
                        } elseif ($media['type'] === 'videogame' && !empty($media['publisher'])) {
                            $meta = $media['publisher'];
                        }
                        ?>
                        <a href="<?= url('media/details/' . $media['id']) ?>" class="feature-card">

                            <!-- Image avec wrapper -->
                            <div class="card-image-wrapper">
                                <img src="<?= $cover_url ?>" alt="Couverture de <?= e($media['title']) ?>">
                            </div>

                            <div class="card-content">
                                <div class="card-top">
                                    <span class="badge type">
                                        <?= $media['type'] === 'book' ? 'Livre'
                                        : ($media['type'] === 'movie' ? 'Film' : 'Jeu vidéo') ?>
                                    </span>
                                    <?php if ($media['stock'] > 0): ?>
                                        <span class="badge dispo">Disponible</span>
                                    <?php else: ?>
                                        <span class="badge indispo">Emprunté</span>
                                    <?php endif; ?>
                                </div>

                                <h3><?= e($media['title']) ?></h3>

                                <?php if (!empty($meta)): ?>
                                    <p class="meta"><?= e($meta) ?></p>
                                <?php endif; ?>

                                <span class="tag"><?= e($media['genre'] ?? 'Genre inconnu') ?></span>
                            </div>
                        </a>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>Aucun média trouvé.</p>
                <?php endif; ?>
            </div>

            <!-- Pagination -->
            <?php 
            $page = isset($_GET['page']) && is_numeric($_GET['page']) ? intval($_GET['page']) : 1;

            if ($pages > 1): ?>
                <nav class="pagination">
                    <ul>
                        <!-- Précédent -->
                        <?php if ($page > 1): ?>
                            <li><a href="?page=<?= $page - 1 ?>">« Précédent</a></li>
                        <?php endif; ?>

                        <!-- Numéros de pages -->
                        <?php
                        $range = 2;
                        $start = max(1, $page - $range);
                        $end = min($pages, $page + $range);

                        if ($start > 1): ?>
                            <li><a href="?page=1">1</a></li>
                            <?php if ($start > 2): ?>
                                <li>...</li>
                            <?php endif;
                        endif;

                        for ($i = $start; $i <= $end; $i++): ?>
                            <li class="<?= $i === $page ? 'active' : '' ?>">
                                <a href="?page=<?= $i ?>"><?= $i ?></a>
                            </li>
                        <?php endfor;

                        if ($end < $pages):
                            if ($end < $pages - 1): ?>
                                <li>...</li>
                            <?php endif; ?>
                            <li><a href="?page=<?= $pages ?>"><?= $pages ?></a></li>
                        <?php endif; ?>

                        <!-- Suivant -->
                        <?php if ($page < $pages): ?>
                            <li><a href="?page=<?= $page + 1 ?>">Suivant »</a></li>
                        <?php endif; ?>
                    </ul>
                </nav>
            <?php endif; ?>
        </div>
    </section>
</main>
