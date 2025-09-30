<?php

/**
 * Affiche le profil de l'utilisateur si connecté 
 * @return void
 */

function profil_index(){
    require_login();

    $user_id = $_SESSION['user_id'];
    $user = get_user_by_id($user_id);

    if(!$user){
        set_flash('error','utilisateur n\existe pas ');
        redirect('home');
    }

    $section = get('section','info');


    $data = [
        'title' => 'Mon Profil',
        'user' => $user,
        'section' => $section,
        'loans' => get_user_active_loans($user_id),
        'loan_history' => get_user_loan_history($user_id)
    ];

    load_view_with_layout('profil/index',$data);
}


/**
 * Affichage du formulaire permettant de mofiier nom/prénom/e_mail (formulaire différent pour mot_de passe)
 * @return void 
 */

function profil_user_edit(){
    require_login();

    $user_id=$_SESSION['user_id'];
    $user=get_user_by_id($user_id);

    if ($user){
        set_flash('error','Utiisateur n\existe pas ');
        redirect('home');
    }

    $data = [
        'title' => 'Modifier mon profil',
        'user' => $user
    ];

    if (is_post()) {
      
        if (!verify_csrf_token(post('csrf_token'))) {
            set_flash('error', 'Token CSRF invalide.');
        } else {
            
            $nom = ucfirst(strtolower(clean_input(post('nom'))));
            $prenom = ucfirst(strtolower(clean_input(post('prenom'))));
            $email = clean_input(post('email'));
            
           
            $errors = [];
            
           
            if (empty($nom)) {
                $errors[] = 'Le nom est obligatoire.';
            } elseif (strlen($nom) < 2 || strlen($nom) > 50) {
                $errors[] = 'Le nom doit contenir entre 2 et 50 caractères.';
            } elseif (!preg_match('/^[a-zA-ZÀ-ÿ\s\-]+$/', $nom)) {
                $errors[] = 'Le nom ne peut contenir que des lettres, espaces et tirets.';
            }
            

            if (empty($prenom)) {
                $errors[] = 'Le prénom est obligatoire.';
            } elseif (strlen($prenom) < 2 || strlen($prenom) > 50) {
                $errors[] = 'Le prénom doit contenir entre 2 et 50 caractères.';
            } elseif (!preg_match('/^[a-zA-ZÀ-ÿ\s\-]+$/', $prenom)) {
                $errors[] = 'Le prénom ne peut contenir que des lettres, espaces et tirets.';
            }
            
            if (empty($email)) {
                $errors[] = 'L\'email est obligatoire.';
            } elseif (!validate_email($email)) {
                $errors[] = 'Format d\'email invalide.';
            } elseif (strlen($email) > 100) {
                $errors[] = 'L\'email ne peut pas dépasser 100 caractères.';
            } elseif (email_exists($email, $user_id)) {
                $errors[] = 'Cette adresse email est déjà utilisée par un autre compte.';
            }
            
            if (!empty($errors)) {
                foreach ($errors as $error) {
                    set_flash('error', $error);
                }
            } else {
                
                if (update_user($user_id, $nom, $prenom, $email)) {
                    $_SESSION['user_nom'] = $nom;
                    $_SESSION['user_prenom'] = $prenom;
                    $_SESSION['user_email'] = $email;
                    
                    set_flash('success', 'Profil mis à jour avec succès !');
                    redirect('user/profil');
                } else {
                    set_flash('error', 'Erreur lors de la mise à jour du profil.');
                }
            }
        }
    }
    
    load_view_with_layout('profil/user_edit', $data);
}


/**
 * Affiche le formulaire de modification mot de passe 
 * @return void
 */

function profil_change_password(){
    require_login();
    
    $data = [
        'title' => 'Changer le mot de passe'
    ];

    if(!is_post()){
        if(!verify_csrf_token(post('csrf_token'))){
            set_flash('error','Token CSRF invalide');
        }else{
            $current_password=post('current_password');
            $new_password=post('new_password');
            $confirm_password=post('confirm_password');
            $user_id=$_SESSION['user_id'];
            $user=get_user_by_id($user_id);

            $errors=[];

            if(empty($current_password)){
                $errors=['Votre mot de passe actuel est necessaire.'];
            }elseif(!verify_password($current_password,$user=['password'])){
                $errors='le mot de passe n\est pas correct';
            }

            if (empty($new_password)) {
                $errors[] = 'Le nouveau mot de passe est obligatoire.';
            } elseif (strlen($new_password) < 8) {
                $errors[] = 'Le nouveau mot de passe doit contenir au moins 8 caractères.';
            } elseif (!preg_match('/(?=.*\d)(?=.*[a-z])(?=.*[A-Z])/', $new_password)) {
                $errors[] = 'Le nouveau mot de passe doit contenir au moins une lettre majuscule, une minuscule et un chiffre.';
            }

            if ($new_password !== $confirm_password) {
                $errors[] = 'Les mots de passe ne correspondent pas.';
            }

            if(!empty($errors)){
                foreach($errors as $error){
                    set_flash('error',$error);
                }
            }else{
                if (update_user_password($user_id,$new_password)){
                    set_flash('success','Mot de passe modifié avec succès .');
                    redirect('user/profil');
                }else{
                    set_flash('error','Erreur lors du  changement  de mot de passe. ');
                }
            }
        }

    }
    load_view_with_layout('profil/change_password');
}


/**
 * Affichage  prêt en cours et  l'historique 
 * @return void
 */

function profil_user_loan(){
    require_login();

    $user_id=$_SESSION['user_id'];
    $loans=get_user_loan_history($user_id);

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
        };
    };
    
    $data = [
        'title' => 'Mes emprunts',
        'loans' => $loans,
        'stats' => $stats
    ];
 load_view_with_layout('profil/user_loan');
}

?>