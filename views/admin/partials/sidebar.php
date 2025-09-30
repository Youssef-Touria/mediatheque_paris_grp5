<aside class="admin-sidebar">
    <h2 class="logo">Médiathèque</h2>
    <nav class="sidebar-nav">
        <a href="<?= url('admin', true) ?>">
            <i class="fa-solid fa-chart-line"></i> Dashboard
        </a>

        <a href="<?= url('admin/medias', true) ?>">
            <i class="fa-solid fa-book"></i> Médias
        </a>

        <a href="<?= url('admin/users_list', true) ?>">
            <i class="fa-solid fa-users"></i> Utilisateurs
        </a>

        <a href="<?= url('admin/loans', true) ?>">
            <i class="fa-solid fa-handshake"></i> Emprunts
        </a>
        <a href="<?= url('admin/loans/overdue', true) ?>" class="sub-link">
            <i class="fa-solid fa-clock"></i> Retards
        </a>

        <a href="<?= url('admin/profile', true) ?>">
            <i class="fa-solid fa-user-shield"></i> Mon profil
        </a>
    </nav>
</aside>
