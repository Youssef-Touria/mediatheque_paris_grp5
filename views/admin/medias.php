<!-- Flash messages -->
<?php if (!empty($_SESSION['flash'])): ?>
    <div class="flash-messages">
        <?php foreach ($_SESSION['flash'] as $type => $message): ?>
            <div class="flash <?= $type ?>"><?= esc($message) ?></div>
        <?php endforeach; ?>
        <?php unset($_SESSION['flash']); ?>
    </div>
<?php endif; ?>

<!-- Bouton ajouter -->
<div class="actions">
    <a href="<?= url('admin/media_create', true) ?>" class="btn-add">
        <i class="fa fa-plus"></i> Ajouter un média
    </a>
</div>

<!-- Statistiques par type -->
<section class="stats">
    <?php if (!empty($medias_count_per_type)): ?>
        <?php foreach ($medias_count_per_type as $row): ?>
            <div class="card">
                <?= $row['type'] === 'book' ? 'Livres' : ($row['type'] === 'movie' ? 'Films' : ($row['type'] === 'videogame' ? 'Jeux vidéo' : ucfirst($row['type']))) ?>
                <span class="badge badge-neutral"><?= esc($row['total']) ?></span>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</section>

<!-- Tableau des médias -->
<table>
    <thead>
        <tr>
            <th>Titre</th>
            <th>Type</th>
            <th>Genre</th>
            <th>Stock</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($medias)): ?>
            <?php foreach ($medias as $media): ?>
                <tr>
                    <td><?= esc($media['title']) ?></td>
                    <td>
                        <span class="badge">
                            <?= $media['type'] === 'book' ? 'Livre' : ($media['type'] === 'movie' ? 'Film' : ($media['type'] === 'videogame' ? 'Jeu vidéo' : ucfirst($media['type']))) ?>
                        </span>
                    </td>
                    <td><?= esc($media['genre']) ?></td>
                    <td>
                        <?php if ($media['stock'] > 0): ?>
                            <span class="badge badge-green"><?= $media['stock'] ?> dispo</span>
                        <?php else: ?>
                            <span class="badge badge-red">Indisponible</span>
                        <?php endif; ?>
                    </td>
                    <td class="actions">
                        <a href="<?= url('admin/edit_media?id=' . $media['id'], true) ?>" class="btn-action">Modifier</a>

                        <a href="<?= url('admin/confirm_delete_media?id=' . $media['id'], true) ?>" class="btn-action danger">
                            Supprimer
                        </a>
                    </td>

                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="5">Aucun média trouvé.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>


<!-- Pagination -->
<?php if (!empty($total_pages) && $total_pages > 1): ?>
    <nav class="pagination">
        <?php if ($current_page > 1): ?>
            <a href="<?= url('medias?page=' . ($current_page - 1), true) ?>" class="page-link">Précédent</a>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
            <a href="<?= url('medias?page=' . $i, true) ?>"
                class="page-link <?= $i === $current_page ? 'active' : '' ?>">
                <?= $i ?>
            </a>
        <?php endfor; ?>

        <?php if ($current_page < $total_pages): ?>
            <a href="<?= url('medias?page=' . ($current_page + 1), true) ?>" class="page-link">Suivant</a>
        <?php endif; ?>
    </nav>
<?php endif; ?>