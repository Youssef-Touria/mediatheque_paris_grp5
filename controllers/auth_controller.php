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

function auth_login() {

	// Rediriger si déjà connecté
	if (is_logged_in()) {
		redirect('home');
	}

	$data = [
		'title' => 'Connexion',
		'admin' => false,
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
			} else {
				// Rechercher l'utilisateur
				$user = get_user_by_email($email);


				if ($user && verify_password($password, $user['password'])) {
					// Connexion réussie
					regenerate_session(true);
					$_SESSION['user_id'] = $user['id'];
					$_SESSION['user_nom'] = $user['nom'];
					$_SESSION['user_prenom'] = $user['prenom'];
					$_SESSION['user_email'] = $user['email'];
					$_SESSION['user_role'] = $user['role'];

					set_flash('success', 'Connexion réussie !');
					if (isset($_SESSION['redirect_after_login'])) {
					// Rediriger vers la page initiale
						$redirect_url = $_SESSION['redirect_after_login'];
						unset($_SESSION['redirect_after_login']);
						redirect($redirect_url);
					}
					else {
					// Rediriger vers la page d'accueil
						redirect('home');
					}
				} else {
					set_flash('error', 'Email ou mot de passe incorrect.');
				}
			}
		}
	}

	load_view_with_layout('auth/login', $data);
}



/**
 * Page d'inscription
 * - Redirige l'utilisateur vers l'accueil s'il est déjà connecté.
 * - Vérifie le token CSRF.
 * - Valide tous les champs (nom/prénom, email et mot de passe).
 * - Vérifie la disponibilité de l'email et la robustesse du mot de passe.
 * - Si toutes les validations passent : crée un nouvel utilisateur.
 * - Affiche un message de succès ou d'erreur selon le résultat.
 * @return void
 */

function auth_register() {
	// Rediriger si déjà connecté
	if (is_logged_in()) {
		redirect('home');
	}

	$data = [
		'title' => 'Inscription'
	];

	if (is_post()) {
		if (!verify_csrf_token(post('csrf_token'))) {
			set_flash('error', 'Token CSRF invalide');
		}
		else {
			$nom = ucfirst(strtolower(clean_input(post('nom'))));
			$prenom = ucfirst(strtolower(clean_input(post('prenom'))));
			$email = clean_input(post('email'));
			$password = post('password');
			$confirm_password = post('confirm_password');

		// Validation
			if (empty($nom) || empty($prenom) || empty($email) || empty($password)) {
				set_flash('error', 'Tous les champs sont obligatoires.');
			}
			else {
				if (strlen($nom) < 2 || strlen($nom) > 50) {
					set_flash('error', 'Le nom doit contenir entre 2 et 50 caractères.');
				}
				if (strlen($prenom) < 2 || strlen($prenom) > 50) {
					set_flash('error', 'Le prénom doit contenir entre 2 et 50 caractères.');
				}
				if (!validate_email($email)) {
					set_flash('error', 'Adresse email invalide.');
				}
				elseif (get_user_by_email($email)) {
					set_flash('error', 'Cette adresse email est déjà utilisée.');
				}
				if (strlen($password) < 8) {
					set_flash('error', 'Le mot de passe doit contenir au moins 8 caractères.');
				}
				if (!preg_match('/(?=.*\d)(?=.*[a-z])(?=.*[A-Z])/', $password)) {
					set_flash('error', 'Le mot de passe doit contenir au moins une lettre majuscule, minuscule et un chiffre.');
				}
				if ($password !== $confirm_password) {
					set_flash('error', 'Les mots de passe ne correspondent pas.');
				}
				if (!has_flash_messages('error')) {
			 // Créer l'utilisateur
					$user_id = create_user($nom, $prenom, $email, $password);

					if ($user_id) {
						set_flash('success', 'Inscription réussie ! Vous pouvez maintenant vous connecter.');
						redirect('auth/login');
					} else {
						set_flash('error', 'Erreur lors de l\'inscription.');
					}
				}
			}
		}
	}

	load_view_with_layout('auth/register', $data);
}

/**
 * Déconnexion
 * détruit la session qui été en court
 * @return void
 */

function auth_logout() {
	logout();
}
