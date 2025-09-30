<table>
    <tr>
        <th>ID</th>
        <th>Média</th>
        <th>Utilisateur</th>
        <th>Date d’emprunt</th>
        <th>Date limite</th>
        <th>Statut</th>
        <th>Action</th>
    </tr>
    <?php if (!empty($loans)): ?>
        <?php foreach ($loans as $loan): ?>
            <tr>
                <td><?= esc($loan['id']) ?></td>
                <td><?= esc($loan['title']) ?> (<?= esc($loan['type']) ?>)</td>
                <td><?= esc($loan['prenom'] . ' ' . $loan['nom']) ?></td>
                <td><?= esc($loan['loan_date']) ?></td>
                <td><?= esc($loan['return_date']) ?></td>
                <td>
                    <?php if ($loan['status'] === 'ongoing'): ?>
                        <?php if (!empty($loan['days_late']) && $loan['days_late'] > 0): ?>
                            <span class="badge badge-red">En retard (<?= esc($loan['days_late']) ?>j)</span>
                        <?php else: ?>
                            <span class="badge badge-green">En cours</span>
                        <?php endif; ?>
                    <?php elseif ($loan['status'] === 'returned'): ?>
                        <span class="badge badge-neutral">Retourné</span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if ($loan['status'] === 'ongoing'): ?>
                        <a href="<?= url('force_return_media/' . $loan['id'], true) ?>" class="btn-action">Forcer le retour</a>
                    <?php endif; ?>

                </td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="7">Aucun emprunt trouvé</td>
        </tr>
    <?php endif; ?>
</table>

<!-- Pagination -->
<?php if (!empty($total_pages) && $total_pages > 1): ?>
    <nav class="pagination">
        <?php if ($current_page > 1): ?>
            <a href="<?= url('loans?page=' . ($current_page - 1), true) ?>" class="page-link">Précédent</a>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
            <a href="<?= url('loans?page=' . $i, true) ?>"
                class="page-link <?= $i === $current_page ? 'active' : '' ?>">
                <?= $i ?>
            </a>
        <?php endfor; ?>

        <?php if ($current_page < $total_pages): ?>
            <a href="<?= url('loans?page=' . ($current_page + 1), true) ?>" class="page-link">Suivant</a>
        <?php endif; ?>
    </nav>
<?php endif; ?>
