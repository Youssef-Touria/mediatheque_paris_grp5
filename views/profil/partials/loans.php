<div class="profile-section">
    <h2>Mes emprunts en cours</h2>

    <?php if (!empty($loans)): ?>
        <ul class="loan-list">
            <?php 
                $f_type = function($type) {
                    return match($type) {
                        'book' => 'Livre',
                        'movie' => 'Film',
                        'videogame' => 'Jeux vidéo',
                    };
                };
            foreach ($loans as $loan): ?>
                <li>
                    <strong><?= esc($loan['title']) ?></strong>
                    (<?= esc($f_type($loan['type'])) ?>) -
                    à rendre avant le <?= esc(date('d/m/Y', strtotime($loan['return_date']))) ?>
                    <a href="<?= url('media/details/' . $loan['media_id']) ?>" class="btn-small">Voir le média</a>
                    <a href="<?= url('loan/return/' . $loan['loan_id']) ?>" class="btn-small">Retourner</a>

                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>Aucun emprunt en cours.</p>
    <?php endif; ?>
</div>
