<?php


//Gestion statistique 

/**
 * Affichage du tableau de bord de l'administrateur.
 * @return void
 */

function admin_index()
{
    require_admin();
    $stats = [
        'total_users' => count_users(),
        'total_medias' => get_total_medias_count(),
        'medias_by_type' => get_medias_count_by_type(),
        'total_loans' => get_total_loans_count(),
        'active_loans' => get_active_loans_count(),
        'returned_loans' => get_returned_loans_count(),
        'overdue_loans' => get_overdue_loans_count(),
        'active_users_this_month' => get_active_users_this_month(),
        'top_medias' => get_top_borrowed_medias(5),
        'loans_by_type' => get_loans_by_media_type()
    ];

    load_view_with_layout('admin/dashboard', ['stats' => $stats], 'admin_layout');
}


/**
 * Affiche la liste des utilisateurs avec pagination.
 * @return void
 */

function admin_users_list()
{
    require_admin();

    $page = (int)get('page', 1);
    if ($page < 1) $page = 1;

    $limit = 20;
    $offset = ($page - 1) * $limit;

    $users = get_all_users($limit, $offset);
    $total_users = count_users();
    $total_pages = ceil($total_users / $limit);

    $current_page = $page;

    $data = [
        'title' => 'Admin - Liste utilisateurs',
        'users' => $users,
        'current_page' => $current_page,
        'total_pages' => $total_pages
    ];
    load_view_with_layout('admin/users', $data, 'admin_layout');
}


/**
 * Affiche la liste des emprunts en retard pour l'administrateur.
 * Vérifie que l'utilisateur est admin, puis charge la vue avec les données.
 * @return void
 */

function admin_loans()
{
    require_admin();

    $loans = get_all_active_loans_with_details();

    $data = [
        'title' => 'Admin - Liste emprunts',
        'loans' => $loans
    ];

    load_view_with_layout('admin/loans', $data, 'admin_layout');
}


/**
 * Affiche la liste de tous les emprunts en cours.
 * @return void
 */
function admin_current_loans()
{
    require_admin();
    $loans = get_all_active_loans_with_details();
    include 'views/admin/current_loans.php';
}



/**
 * Affiche la liste de tous les emprunts en retard.
 * @return void
 */

function admin_overdue_loans()
{
    require_admin();
    $overdue_loans = get_overdue_loans();
    include 'views/admin/overdue_loans.php';
}


//Gestion utlisateur admin 


/**
 * Affiche le détail d'un utilisateur.
 * @return void
 */

function admin_user_details()
{
    require_admin();
    $user_id = (int)get('id', 0);

    if ($user_id <= 0) {
        set_flash('error', 'ID utilisateur invalide');
        redirect('admin/users_list', true);
    }

    $user = get_user_by_id($user_id);

    if (!$user) {
        set_flash('error', 'Utilisateur introuvable');
        redirect('admin/users_list', true);
    }

    $active_loans = get_user_active_loans($user_id);
    $loan_history = get_user_loan_history($user_id);
    $active_loans_count = count_user_active_loans($user_id);
    $has_overdue = user_has_overdue_loans($user_id);

    $data = [
        'title' => 'Admin - Détail utilisateur',
        'user' => $user,
        'active_loans' => $active_loans,
        'loan_history' => $loan_history,
        'active_loans_count' => $active_loans_count,
        'has_overdue' => $has_overdue
    ];

    load_view_with_layout('admin/user_detail', $data, 'admin_layout');
}


/**
 * Affiche les informations d'un utilisateur et ses emprunts actifs.
 * Vérifie que l'utilisateur connecté est administrateur.
 * Redirige si l'ID est invalide ou si l'utilisateur n'existe pas.
 * @return void
 */


function admin_user_detail()
{
    require_admin();
    $id = get('id');
    $user = get_user_by_id($id);
    if (!$user) {
        set_flash('error', 'Utilisateur non trouvé');
        redirect('admin/user_list', true);
    }
    $loans = get_user_active_loans($id);

    $data = [
        'title' => 'Admin - Détail utilisateur',
        'user' => $user,
        'loans' => $loans
    ];

    load_view_with_layout('admin/user_detail', $data, 'admin_layout');
}



function admin_medias($type = null)
{
    require_admin();

    $page = get('page', 1);
    if ($page < 1) $page = 1;

    $limit = 20;
    $offset = ($page - 1) * $limit;

    $medias = get_all_medias($offset, $limit, $type);
    $total_medias = get_total_medias_count();
    $total_pages = ceil($total_medias / $limit);

    $current_page = $page;

    $data = [
        'title' => 'Admin - Liste médias',
        'medias' => $medias,
        'current_page' => $current_page,
        'total_pages' => $total_pages,
        'medias_count_per_type' => get_medias_count_by_type(),
        'csrf' => generate_csrf_token()
    ];
    load_view_with_layout('admin/medias', $data, 'admin_layout');
}

/**
 * Force le retour d’un média emprunté.
 * Vérifie des requêtes POST et le token CSRF.
 * @return void
 */

function admin_force_return_media($loan_id)
{
    require_admin();
    if ($loan_id <= 0) {
        set_flash('error', 'ID d\'emprunt invalide');
        redirect('admin/loans', true);
    }
    $loan = get_loan_by_id($loan_id);
    if (!$loan || $loan['status'] !== 'ongoing') {
        set_flash('error', 'Emprunt introuvable ou déjà rendu');
        redirect('admin/loans', true);
    }

    if (update_loan_status_and_return_date($loan_id)) {
        increase_media_stock($loan['media_id']);
        set_flash('success', 'Retour forcé effectué avec succès');
    } else {
        set_flash('error', 'Erreur lors du retour forcé');
    }

    redirect('admin/loans', true);
}

/**
 * Affiche la confirmation de suppression d'un média.
 * Vérifie que l'utilisateur est admin et que le média existe.
 * @return void
 */
function admin_confirm_delete_media()
{
    require_admin();

    $id = (int)get('id', 0);
    $media = get_media_by_id($id);

    if (!$media) {
        set_flash('error', 'Média introuvable');
        redirect('admin/medias', true);
    }

    $data = [
        'title' => 'Confirmation suppression',
        'media' => $media,
        'csrf' => generate_csrf_token()
    ];

    load_view_with_layout('admin/media_delete_confirm', $data, 'admin_layout');
}

/**
 * Supprime un média après confirmation.
 * Vérifie la requête POST, le token CSRF et les emprunts actifs.
 * @return void
 */

function admin_delete_media()
{
    require_admin();

    if (!is_post()) {
        set_flash('error', 'Méthode non autorisée');
        redirect('admin/medias', true);
    }
    $csrf_token = post('csrf_token');
    if (!verify_csrf_token($csrf_token)) {
        set_flash('error', 'Token de sécurité invalide');
        redirect('admin/medias', true);
    }
    $media_id = (int)post('media_id', 0);
    if ($media_id <= 0) {
        set_flash('error', 'ID média invalide');
        redirect('admin/medias', true);
    }
    $media = get_media_by_id($media_id);
    if (!$media) {
        set_flash('error', 'Média introuvable');
        redirect('admin/medias', true);
    }

    if (media_has_active_loans($media_id)) {
        set_flash('error', 'Impossible de supprimer un média ayant des emprunts en cours');
        redirect('admin/medias', true);
    }

    delete_media_image($media_id);

    if (delete_media($media_id)) {
        set_flash('success', 'Média "' . esc($media['title']) . '" supprimé avec succès');
    } else {
        set_flash('error', 'Erreur lors de la suppression du média');
    }

    redirect('admin/medias', true);
}

function admin_edit_media()
{
    require_admin();
    $id = (int)get('id', 0);
    $media = get_media_by_id($id);

    if (!$media) {
        set_flash('error', 'Média introuvable');
        redirect('admin/medias', true);
    }

    // Charger les détails spécifiques
    switch ($media['type']) {
        case 'book':
            $media = get_book_details($id);
            break;
        case 'movie':
            $media = get_movie_details($id);
            break;
        case 'videogame':
            $media = get_game_details($id);
            break;
    }

    $data = [
        'title' => 'Modifier un média',
        'media' => $media,
        'csrf'  => generate_csrf_token()
    ];

    load_view_with_layout('admin/media_edit', $data, 'admin_layout');
}


function admin_update_media()
{
    require_admin();

    if (!is_post()) {
        set_flash('error', 'Méthode non autorisée.');
        redirect('admin/medias', true);
    }

    $csrf_token = post('csrf_token');
    if (!verify_csrf_token($csrf_token)) {
        set_flash('error', 'Token CSRF invalide.');
        redirect('admin/medias', true);
    }

    $media_id = (int) post('media_id', 0);
    $media = get_media_by_id($media_id);

    if (!$media) {
        set_flash('error', 'Média introuvable.');
        redirect('admin/medias', true);
    }

    // Champs communs
    $title = post('title');
    $genre = post('genre');
    $year  = (int) post('year');
    $stock = (int) post('stock');
    $image = null;

    if (!empty($_FILES['cover_image']['name'])) {
        $image = upload_media_image($_FILES['cover_image'], $media_id);
    }

    $success = false;

    // Mise à jour spécifique selon le type
    switch ($media['type']) {
        case 'book':
            $author  = post('author');
            $isbn    = trim(post('isbn')); // ⚡ important : supprime espaces invisibles
            $pages   = (int) post('pages');
            $summary = post('summary');

            $isbn = trim(post('isbn'));
            if ($isbn === '') {
                set_flash('error', 'ISBN manquant.');
                redirect('admin/edit_media?id=' . $media_id, true);
                return;
            }


            // Vérif ISBN déjà pris par un autre livre
            if (isbn_exists($isbn, $media_id)) {
                set_flash('error', 'Cet ISBN est déjà utilisé par un autre livre.');
                redirect('admin/edit_media?id=' . $media_id, true);
                return; // ⚡ stoppe l’exécution, évite d’aller jusqu’à UPDATE
            }

            $success = update_book(
                $media_id,
                $title,
                $author,
                $isbn,
                $genre,
                $year,
                $pages,
                $summary,
                $stock,
                $image
            );
            break;



        case 'movie':
            $director = post('director');
            $duration = (int) post('duration');
            $rating   = post('rating');
            $synopsis = post('synopsis');
            $success  = update_movie($media_id, $title, $director, $genre, $year, $duration, $rating, $synopsis, $stock, $image);
            break;

        case 'videogame':
            $publisher   = post('publisher');
            $platform    = post('platform');
            $min_age     = (int) post('min_age');
            $description = post('description');
            $success     = update_game($media_id, $title, $publisher, $platform, $genre, $year, $min_age, $description, $stock, $image);
            break;
    }

    if ($success) {
        set_flash('success', 'Média mis à jour avec succès.');
    } else {
        set_flash('error', 'Erreur lors de la mise à jour du média.');
    }

    redirect('admin/medias', true);
}

function admin_media_create() {
    require_admin();

    $data = [
        'title' => 'Ajouter un média',
        'csrf'  => generate_csrf_token()
    ];

    load_view_with_layout('admin/media_create', $data, 'admin_layout');
}


function admin_media_store() {
    require_admin();

    if (!is_post()) {
        set_flash('error', 'Méthode non autorisée.');
        redirect('admin/medias', true);
    }

    $csrf_token = post('csrf_token');
    if (!verify_csrf_token($csrf_token)) {
        set_flash('error', 'Token CSRF invalide.');
        redirect('admin/medias', true);
    }

    // Champs communs
    $title = post('title');
    $type  = post('type'); // ⚡ à ajouter dans le formulaire
    $genre = post('genre');
    $year  = (int) post('year');
    $stock = (int) post('stock');
    $image = null;

    if (!empty($_FILES['cover_image']['name'])) {
        $image = upload_media_image($_FILES['cover_image'], 0); // provisoire
    }

    $success = false;

    switch ($type) {
        case 'book':
            $success = create_book(
                $title,
                post('author'),
                post('isbn'),
                $genre,
                $year,
                (int) post('pages'),
                post('summary'),
                $stock,
                $image
            );
            break;

        case 'movie':
            $success = create_movie(
                $title,
                post('director'),
                $genre,
                $year,
                (int) post('duration'),
                post('rating'),
                post('synopsis'),
                $stock,
                $image
            );
            break;

        case 'videogame':
            $success = create_game(
                $title,
                post('publisher'),
                post('platform'),
                $genre,
                $year,
                (int) post('min_age'),
                post('description'),
                $stock,
                $image
            );
            break;
    }

    if ($success) {
        set_flash('success', 'Média ajouté avec succès.');
    } else {
        set_flash('error', 'Erreur lors de l’ajout du média.');
    }

    redirect('admin/medias', true);
}
