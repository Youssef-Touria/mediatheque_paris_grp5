<div class="profile-section">
    <h2>Historique des emprunts</h2>

    <?php 
    $f_type = function($type) {
        return match($type) {
            'book' => 'Livre',
            'movie' => 'Film',
            'videogame' => 'Jeux vidéo',
        };
    };
    if (!empty($loan_history)): ?>
        <ul class="history-list">
            <?php foreach ($loan_history as $loan): ?>
                <li>
                    <strong><?= esc($loan['title']) ?></strong>
                    (<?= esc($f_type($loan['type'])) ?>) -
                    rendu le <?= esc(date('d/m/Y', strtotime($loan['return_date']))) ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>Aucun emprunt passé.</p>
    <?php endif; ?>
</div>
