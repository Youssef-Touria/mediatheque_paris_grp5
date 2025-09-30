

<!-- Statistiques principales -->
<section class="stats">
    <a href="<?= url('medias', true) ?>" class="card">
        <div>
            <h3>Total Médias</h3>
            <p><?= esc($stats['total_medias']) ?></p>
        </div>
        <span class="badge badge-neutral">Gérer</span>
    </a>

    <a href="<?= url('users_list', true) ?>" class="card">
        <div>
            <h3>Total Utilisateurs</h3>
            <p><?= esc($stats['total_users']) ?></p>
        </div>
        <span class="badge badge-neutral">Voir</span>
    </a>

    <a href="<?= url('loans', true) ?>" class="card">
        <div>
            <h3>Emprunts actifs</h3>
            <p><?= esc($stats['active_loans']) ?></p>
        </div>
        <span class="badge badge-neutral">Détails</span>
    </a>

    <a href="<?= url('loans', true) ?>" class="card">
        <div>
            <h3>Emprunts en retard</h3>
            <p><?= esc($stats['overdue_loans']) ?></p>
        </div>
        <span class="badge badge-red">⚠</span>
    </a>
</section>

<!-- Section Quick Actions -->
<section class="quick-actions">
    <h2>Actions rapides</h2>
    <div class="actions-grid">
        <a href="<?= url('admin/media_create', true) ?>" class="btn-quick"><i class="fa fa-plus"></i> Nouveau média</a>
        <a href="<?= url('loans', true) ?>" class="btn-quick"><i class="fa fa-clock"></i> Emprunts en retard</a>
    </div>
</section>

<!-- Médias les plus empruntés -->
<section class="top-medias">
    <h2>Top 5 des médias empruntés</h2>
    <table>
        <tr><th>Titre</th><th>Type</th><th>Emprunts</th></tr>
        <?php if (!empty($stats['top_medias'])): ?>
            <?php foreach ($stats['top_medias'] as $media): ?>
                <tr>
                    <td><?= esc($media['title']) ?></td>
                    <td><?= esc(ucfirst($media['type'])) ?></td>
                    <td><?= esc($media['borrow_count']) ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="3">Aucun média emprunté</td></tr>
        <?php endif; ?>
    </table>
</section>
