<?php

//connaitre histotique emprunt

function get_user_loan_history($user_id) {
    $query = "SELECT
                l.id,
                l.loan_date,
                l.return_date,
                l.return_date,
                l.status,
                m.title,
                m.type,
                CASE
                    WHEN l.status = 'returned' AND l.return_date > l.return_date
                    THEN DATEDIFF(l.return_date, l.return_date)
                    ELSE 0
                END as days_late
              FROM loans l
              JOIN medias m ON l.media_id = m.id
              WHERE l.user_id = ? AND l.status = 'returned'
              ORDER BY l.loan_date DESC";
    return db_select($query, [$user_id]);
}




// Connaitre en détail les emprunts actif d'un user

function get_all_active_loans_with_details() {
    $query = "SELECT
                l.id,
                l.loan_date,
                l.return_date,
                l.status,
                u.nom,
                u.prenom,
                u.email,
                m.title,
                m.type,
                CASE
                    WHEN l.return_date < CURDATE() THEN DATEDIFF(CURDATE(), l.return_date)
                    ELSE 0
                END as days_late
              FROM loans l
              JOIN users u ON l.user_id = u.id
              JOIN medias m ON l.media_id = m.id
              WHERE l.status = 'ongoing'
              ORDER BY l.return_date ASC";
    return db_select($query);
}




// Vérifie si un user peut emprunter 
function can_user_borrow($user_id, $media_id) {
    $query1 = "SELECT stock FROM medias WHERE id = ?";
    $media = db_select_one($query1, [$media_id]);
    if (!$media || $media['stock'] <= 0) {
        return false;
    }
    
    $query2 = "SELECT COUNT(*) as total FROM loans 
               WHERE user_id = ? AND status = 'ongoing'";
    $result = db_select_one($query2, [$user_id]);
    if ($result['total'] >= 3) {
        return false;
    }
    return true;
}

// connaitre emprunt actif d'un utilisateur
function get_user_active_loans($user_id) {
    $query = "SELECT
                l.id as loan_id,
                m.id as media_id,
                l.loan_date,
                DATE_ADD(l.loan_date, INTERVAL 14 DAY) as return_date,
                m.title,
                m.type
              FROM loans l
              JOIN medias m ON l.media_id = m.id
              WHERE l.user_id = ? AND l.status = 'ongoing'
              ORDER BY l.return_date ASC";

    return db_select($query, [$user_id]);
}



 /**
 * Compte les emprunts actifs d'un utilisateur
 * @param int $user_id ID de l'utilisateur
 * @return int Nombre d'emprunts actifs
 */

function count_user_active_loans($user_id) {
    $query = "SELECT COUNT(*) as total FROM loans WHERE user_id = ? AND status = 'ongoing'";
    $result = db_select_one($query, [$user_id]);
    return $result['total'] ?? 0;
}


// Créer un nouvel emprunt
function create_loan($user_id, $media_id) {
    if (empty($user_id) || empty($media_id)) {
        return [
            'success' => false,
            'message' => 'Paramètres invalides'
        ];
    }
    // vérifie si l'user existe
    $query1 = "SELECT id FROM users WHERE id = ?";
    $user = db_select_one($query1, [$user_id]);
    if (!$user) {
        return [
            'success' => false,
            'message' => 'Utilisateur introuvable'
        ];
    }
    // compte le nombre de pret actif de l'user
    $query2 = "SELECT COUNT(*) as total FROM loans WHERE user_id = ? AND status = 'ongoing'";
    $result = db_select_one($query2, [$user_id]);
    if ($result['total'] >= 3) {
        return [
            'success' => false,
            'message' => 'Vous avez déjà atteint la limite de 3 emprunts simultanés'
        ];
    }
    //
    $query3 = "SELECT COUNT(*) as total FROM loans
               WHERE user_id = ? AND status = 'ongoing' AND return_date < CURDATE()";
    $retard = db_select_one($query3, [$user_id]);
    if ($retard['total'] > 0) {
        return [
            'success' => false,
            'message' => 'Vous avez des emprunts en retard. Veuillez les retourner avant d\'emprunter'
        ];
    }
    $date_emprunt = date('Y-m-d');
    $return_date = date('Y-m-d', strtotime($date_emprunt . '+ 14 days'));

    $query4 = "INSERT INTO loans (user_id, media_id, loan_date, return_date)
               VALUES (?, ?, CURDATE(), CURDATE() + INTERVAL 14 DAY)";
    $ok1 = db_execute($query4, [$user_id, $media_id]);

    // $query5 = "UPDATE medias SET stock = stock - 1 WHERE id = ?";
    // $ok2 = db_execute($query5, [$media_id]);
    if ($ok1 && $ok2) {
        return [
            'success' => true,
            'message' => 'Emprunt enregistré avec succès. Date de retour prévue : ' . date('d/m/Y', strtotime($return_date))
        ];
    } else {
        return [
            'success' => false,
            'message' => 'Une erreur est survenue. Veuillez réessayer'
        ];
    }
}





 //prend en compte le retour d'unemprunt en mettant à jour le stock
function return_loan($loan_id) {
    $query1 = "SELECT media_id FROM loans WHERE id = ? AND status = 'ongoing'";
    $loan = db_select_one($query1, [$loan_id]);

    if (!$loan) {
        return false;
    }
    $query2 = "UPDATE loans SET status = 'returned', return_date = CURDATE() WHERE id = ?";
    $ok1 = db_execute($query2, [$loan_id]);
    
    //  décrémentation du  stock
    $query3 = "UPDATE medias SET stock = stock + 1 WHERE id = ?";
    $ok2 = db_execute($query3, [$loan['media_id']]);
    
    return ($ok1 && $ok2);
}


 // l'admin récupére les retards
 
function get_overdue_loans() {
    $query = "SELECT
                l.id,
                l.loan_date,
                DATE_ADD(l.loan_date, INTERVAL 14 DAY) as return_date,
                u.nom,
                u.prenom,
                u.email,
                m.title,
                m.type,
                DATEDIFF(CURDATE(), DATE_ADD(l.loan_date, INTERVAL 14 DAY)) as jours_retard
              FROM loans l
              JOIN users u ON l.user_id = u.id
              JOIN medias m ON l.media_id = m.id
              WHERE l.status = 'ongoing' AND l.return_date < CURDATE()
              ORDER BY l.return_date ASC";
    return db_select($query);
}


function user_has_overdue_loans($user_id) {
    $query = "SELECT COUNT(*) as total
              FROM loans
              WHERE user_id = ?
              AND status = 'ongoing'
              AND return_date < CURDATE()";
    $result = db_select_one($query, [$user_id]);
    return $result && $result['total'] > 0;
}


function get_loan_by_id($loan_id) {
    $query = "SELECT * FROM loans WHERE id = ?";
    return db_select_one($query, [$loan_id]);
}





// statistique emprunt


function get_total_loans_count() {
    $query = "SELECT COUNT(*) as total FROM loans";
    $result = db_select_one($query);
    return $result['total'];
}

 // Statisitque des emprunt actif qu'ils soient en retard ou pas
function get_active_loans_count() {
    $query = "SELECT COUNT(*) as total FROM loans WHERE status = 'ongoing'";
    $result = db_select_one($query);
    return $result['total'];
}

function get_returned_loans_count() {
    $query = "SELECT COUNT(*) as total FROM loans WHERE status = 'returned'";
    $result = db_select_one($query);
    return $result['total'];
}


function get_overdue_loans_count() {
    $query = "SELECT COUNT(*) as total FROM loans
              WHERE status = 'ongoing'
              AND return_date < CURDATE()";
    $result = db_select_one($query);
    return $result['total'];
}


function get_top_borrowed_medias($limit = 10) {
    $query = "SELECT
                m.title,
                m.type,
                COUNT(l.id) as borrow_count
              FROM loans l
              JOIN medias m ON l.media_id = m.id
              GROUP BY l.media_id
              ORDER BY borrow_count DESC
              LIMIT ?";

    return db_select($query, [$limit]);
}

//Pour récuperer par type
function get_loans_by_media_type() {
    $query = "SELECT
                m.type,
                COUNT(l.id) as total
              FROM loans l
              JOIN medias m ON l.media_id = m.id
              GROUP BY m.type";
    return db_select($query);
}


function get_active_users_this_month() {
    $query = "SELECT COUNT(DISTINCT user_id) as total
              FROM loans
              WHERE YEAR(loan_date) = YEAR(CURDATE())
              AND MONTH(loan_date) = MONTH(CURDATE())";
    $result = db_select_one($query);
    return $result['total'];
}

function insert_loan($user_id, $media_id) {
    $query = "INSERT INTO loans (user_id, media_id, loan_date, status)
               VALUES (?, ?, NOW(), 'ongoing')";
    return db_execute($query, [$user_id, $media_id]) ? db_last_insert_id() : false;
}

function decrease_media_stock($media_id) {
    $query = "UPDATE medias SET stock = stock - 1 WHERE id = ?";
    return db_execute($query, [$media_id]);
}

function update_loan_status_and_return_date($loan_id) {
    $query = "UPDATE loans SET status = 'returned', return_date = NOW() WHERE id = ?";
    return db_execute($query, [$loan_id]);
}

function increase_media_stock($media_id) {
    $query = "UPDATE medias SET stock = stock + 1 WHERE id = ?";
    return db_execute($query, [$media_id]);
}