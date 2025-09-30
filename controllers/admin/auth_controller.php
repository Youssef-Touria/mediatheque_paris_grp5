<?php
// Contrôleur d'authentification

/**
 * Page de connexion
 *  Redirige l'utilisateur vers l'accueil s'il est déjà connecté.
 * - Vérifie le token CSRF pour éviter les attaques cross-site (sécurisation ).
 * - Vérifie que l'email et le mot de passe sont fournis.
 * - Cherche l'utilisateur par email et compare le mot de passe.
 * - En cas de succès : régénère la session, stocke les infos utilisateur
 *   et redirige vers la page prévue ou l'accueil.
 * - En cas d'échec : affiche un message d'erreur.
 *
 * @return void
 */
function auth_index() {
	auth_login();
}


function auth_login() {

	// Rediriger si déjà connecté
	if (is_logged_in()) {
		redirect('admin', true);
	}

	$data = [
		'title' => 'Connexion',
		'admin' => true,
	];

	if (is_post()) {
		if (!verify_csrf_token(post('csrf_token'))) {
			set_flash('error', 'Token CSRF invalide');
		}
		else {
			$email = clean_input(post('email'));
			$password = post('password');

			if (empty($email) || empty($password)) {
				set_flash('error', 'Email et mot de passe obligatoires.');
			}
			else {
				// Rechercher l'utilisateur
				$user = get_user_by_email($email);

				if ($user && verify_password($password, $user['password']) && ($user['role'] === 'admin' || $user['role'] === 'superadmin')) {
					
					// Connexion réussie
					regenerate_session(true);
					$_SESSION['user_id'] = $user['id'];
					$_SESSION['user_nom'] = $user['nom'];
					$_SESSION['user_prenom'] = $user['prenom'];
					$_SESSION['user_email'] = $user['email'];
					$_SESSION['user_role'] = $user['role'];

					set_flash('success', 'Connexion réussie !');
					redirect('admin', true);
				}
				else {
					set_flash('error', 'Erreur.');
				}
			}
		}
	}

	load_view('admin/login', $data);
}


/**
 * Déconnexion
 * détruit la session qui été en court
 * @return void
 */

function auth_logout() {
	logout();
}
