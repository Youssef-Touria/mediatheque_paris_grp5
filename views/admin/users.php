

<!-- Flash messages -->
<?php if (!empty($_SESSION['flash'])): ?>
    <div class="flash-messages">
        <?php foreach ($_SESSION['flash'] as $type => $message): ?>
            <div class="flash <?= $type ?>"><?= esc($message) ?></div>
        <?php endforeach; ?>
        <?php unset($_SESSION['flash']); ?>
    </div>
<?php endif; ?>


<!-- Tableau utilisateurs -->

<table>
    <tr>
        <th>ID</th>
        <th>Nom complet</th>
        <th>Email</th>
        <th>Rôle</th>
        <th>Action</th>
    </tr>
    <?php if (!empty($users)): ?>
        <?php foreach ($users as $user): ?>
            <tr>
                <td><?= esc($user['id']) ?></td>
                <td><?= esc($user['prenom'] . ' ' . $user['nom']) ?></td>
                <td><?= esc($user['email']) ?></td>
                <td>
                    <?php if ($user['role'] === 'superadmin'): ?>
                        <span class="badge badge-green">Superadmin</span>
                    <?php elseif ($user['role'] === 'admin'): ?>
                        <span class="badge badge-green">Admin</span>
                    <?php else: ?>
                        <span class="badge badge-neutral">Membre</span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if ($user['role'] !== 'superadmin' && $user['role'] !== $_SESSION['user_role']): ?>
                        <a href="<?= url('user/update/' . $user['id'], true) ?>" class="btn-action">Modifier</a>
                        <a href="<?= url('user/delete/' . $user['id'], true) ?>" class="btn-action danger">Supprimer</a>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="5">Aucun utilisateur trouvé.</td>
        </tr>
    <?php endif; ?>
</table>

<!-- Pagination -->
<?php if (!empty($total_pages) && $total_pages > 1): ?>
<nav class="pagination">
    <?php if ($current_page > 1): ?>
        <a href="<?= url('users_list?page=' . ($current_page - 1), true) ?>" class="page-link">Précédent</a>
    <?php endif; ?>

    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
        <a href="<?= url('users_list?page=' . $i, true) ?>" 
           class="page-link <?= $i === $current_page ? 'active' : '' ?>">
           <?= $i ?>
        </a>
    <?php endfor; ?>

    <?php if ($current_page < $total_pages): ?>
        <a href="<?= url('users_list?page=' . ($current_page + 1), true) ?>" class="page-link">Suivant</a>
    <?php endif; ?>
</nav>
<?php endif; ?>
