<?php

// gestion des emprunts

//affichage des emprunts
function loan_index(){
    require_login();
    $user_id=$_SESSION['user_id'];
    $active_loans=get_user_active_loans($user_id);
    $loan_count=count_user_active_loans($user_id);
    $data=[
        'title'=>"mes emprunts",
        'loans'=>$active_loans,
        'loan_count'=>$loan_count,
        'max_loans'=>3
    ];
    load_view_with_layout('loan/index',$data);
}


// emprunter un media 
function loan_create() {
    require_login();
    $media_id = isset($_POST['media_id']) ? (int)$_POST['media_id'] : 0;

    if (!is_post() || !media_exists($media_id)) {
        set_flash('error', 'Média introuvable ou méthode non autorisée.');
        redirect('media');
    }

    $user_id = $_SESSION['user_id'];
    $loan_count = count_user_active_loans($user_id);
    $media_stock = get_media_stock($media_id);
    if ($loan_count >= 3) {
        set_flash('error', 'Vous avez déjà 3 emprunts en cours.');
        redirect('media/details/' . $media_id);
    }
    
    if ($media_stock <= 0) {
        set_flash('error', 'Ce média n\'est plus disponible.');
        redirect('media/details/' . $media_id);
    }

    if (user_has_overdue_loans($user_id)) {
        set_flash('error', 'Vous avez des emprunts en retard. Veuillez les retourner avant d\'emprunter à nouveau.');
        redirect('media/details/' . $media_id);
    }

    $loan_id = create_loan($user_id, $media_id);
    if ($loan_id) {
        $stock_updated = decrease_media_stock($media_id);
        if ($stock_updated) {
            set_flash('success', 'Média emprunté avec succès !');
        } else {
            set_flash('error', 'Erreur lors de la mise à jour du stock.');
        }
    } else {
        set_flash('error', 'Erreur lors de l\'emprunt du média.');
    }
        redirect('media/details/' . $media_id);
}


 // retour du media emprunter 

function loan_return($loan_id) {
    require_login();
    $loan = get_loan_by_id($loan_id);
    if (!$loan) {
        set_flash('error', 'Emprunt introuvable.');
        redirect('profil/?section=loans');
    }
    if (!is_admin() && $loan['user_id'] != $_SESSION['user_id']) {
        set_flash('error', 'Vous n\'avez pas les droits pour cette action.');
        redirect('profil/?section=loans');
    }
    if ($loan['status'] != 'ongoing') {
        set_flash('error', 'Cet emprunt a déjà été retourné.');
        redirect('profil/?section=loans');
    }
    $loan_updated = update_loan_status_and_return_date($loan_id);
    $stock_updated = increase_media_stock($loan['media_id']);

    if ($loan_updated && $stock_updated) {
        $return_due_date = strtotime($loan['return_due_date']);
        $today = strtotime(date('Y-m-d'));

        if ($today > $return_due_date) {
            $days_late = floor(($today - $return_due_date) / (60 * 60 * 24));
            set_flash('success', 'Média retourné avec succès. Il était en retard de ' . $days_late . ' jour(s).');
        } else {
            set_flash('success', 'Média retourné avec succès. Merci !');
        }
    } else {
        set_flash('error', 'Erreur lors du retour du média.');
    }

    if (is_admin() && isset($_GET['admin'])) {
        redirect('loan/admin');
    } else {
        redirect('profil/?section=loans');
    }
}

// administration des emprunts

function loan_admin() {
    require_admin();
    $active_loans = get_all_active_loans_with_details();
    
    // connaitre les umprunts en retard et ceux qui ne le sont pas 
    $overdue_loans = [];
    $normal_loans = [];
    
    foreach ($active_loans as $loan) {
        if ($loan['days_late'] > 0) {
            $overdue_loans[] = $loan;
        } else {
            $normal_loans[] = $loan;
        }
    }
    
    $data = [
        'title' => 'Gestion des emprunts',
        'overdue_loans' => $overdue_loans,
        'normal_loans' => $normal_loans,
        'total_active' => count($active_loans),
        'total_overdue' => count($overdue_loans)
    ];
    load_view_with_layout('loan/admin', $data);
}


//historique des emprunts 

function loan_user_history() {
    require_admin();
    
    $user_id = isset($_GET['user_id']) ? (int)$_GET['user_id'] : 0;
    
    $user = get_user_by_id($user_id);
    if (!$user) {
        set_flash('error', 'Utilisateur introuvable.');
        redirect('user/admin');
    }
    // Récupérer via le model
    $loans = get_user_loan_history($user_id);
    
   
    $stats = [
        'total_loans' => count($loans),
        'active_loans' => 0,
        'returned_loans' => 0,
        'overdue_count' => 0
    ];
    
    foreach ($loans as $loan) {
        if ($loan['status'] == 'ongoing') {
            $stats['active_loans']++;
            if ($loan['days_late'] > 0) {
                $stats['overdue_count']++;
            }
        } else {
            $stats['returned_loans']++;
        }
    }
    $data = [
        'title' => 'Historique des emprunts de ' . $user['prenom'] . ' ' . $user['nom'],
        'user' => $user,
        'loans' => $loans,
        'stats' => $stats
    ];
    
    load_view_with_layout('loan/user_history', $data);
}

// statistique des emprunt global 
function loan_stats() {
    require_admin();
    
    $stats = [];

    $stats['total_tous_les_emprunts'] = get_total_loans_count();
    $stats['emprunts_en_cours'] = get_active_loans_count();
    $stats['emprunts_retournes'] = get_returned_loans_count();
    $stats['emprunts_en_retard'] = get_overdue_loans_count();
    
    $stats['top_10_medias'] = get_top_borrowed_medias(10);
    
 // faire classement par type 
    $emprunts_par_type = get_loans_by_media_type();
    
  
    $stats['emprunts_par_type'] = [
        'book' => 0,
        'movie' => 0,
        'videogame' => 0
    ];
    
    foreach ($emprunts_par_type as $row) {
        $stats['emprunts_par_type'][$row['type']] = $row['total'];
    }
    
    $stats['utilisateurs_actifs'] = get_active_users_this_month();
    
    $data = [
        'title' => 'Tableau de bord - Statistiques',
        'stats' => $stats
    ];
    load_view_with_layout('loan/stats', $data);
}