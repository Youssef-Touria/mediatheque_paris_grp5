<?php
// Contrôleur pour la page d'accueil

/**
 * Page d'accueil
 * Prépare les données nécessaires pour la vue d’accueil et les transmet au layout.
 * La page présente un message de bienvenue ainsi qu’une liste des fonctionnalités
 * @return void
*/

function home_index() {
	$data = [
		'title' => 'Accueil',
		'message' => 'Bienvenue sur votre application PHP MVC !',
		'features' => [
			'Architecture MVC claire',
			'Système de routing simple',
			'Templating HTML/CSS',
			'Gestion de base de données',
			'Sécurité intégrée'
		]
	];
	
	load_view_with_layout('home/index', $data);
}

/**
 * Page à propos
 * Affiche une description de l’application et de son objectif.
 * @return void
 */

function home_about() {
	$data = [
		'title' => 'À propos',
		'content' => 'Cette application est un starter kit PHP MVC développé avec une approche procédurale.'
	];
	
	load_view_with_layout('home/about', $data);
}

/**
 * Page contact
 * Gère l’affichage et le traitement du formulaire de contact :
 * Vérifie la validité du token CSRF pour éviter les attaques Cross-Site Request Forgery.
 * Nettoie les entrées utilisateur (nom, prénom, email, message).
 * Vérifie que tous les champs sont renseignés et que l’email est valide.
 * Simule l’envoi d’un message.
 * Redirige après succès pour éviter la double soumission du formulaire.
 *
 * @return void
 */
function home_contact() {
	$data = [
		'title' => 'Contact'
	];
	
	if (is_post()) {
		if (!verify_csrf_token(post('csrf_token'))) {
			set_flash('error', 'Token CSRF invalide');
		}
		else {
			$nom = ucfirst(strtolower(clean_input(post('nom'))));
			$prenom = ucfirst(strtolower(clean_input(post('prenom'))));
			$email = clean_input(post('email'));
			$message = clean_input(post('message'));
			
		// Validation simple
			if (empty($nom) || empty($prenom) || empty($email) || empty($message)) {
				set_flash('error', 'Tous les champs sont obligatoires.');
			} elseif (!validate_email($email)) {
				set_flash('error', 'Adresse email invalide.');
			} else {
			// Ici vous pourriez envoyer l'email ou sauvegarder en base
				set_flash('success', 'Votre message a été envoyé avec succès !');
				redirect('home/contact');
			}
		}
	}
	
	load_view_with_layout('home/contact', $data);
} 


/**
 * Page profile
 * @return void
 */
function home_profile() {
	$data = [
		'title' => 'Profile',
		'message' => 'Bienvenue sur votre profil',
		'content' => 'Cette application est un starter kit PHP MVC développé avec une approche procédurale.'
	];
	
	load_view_with_layout('home/profile', $data);
} 

/**
 * Page test
 * @return void
 */
function home_test() {
	$data = [
		'title' => 'Page test',
		'message' => 'Bienvenue sur votre page test',
	];
	
	load_view_with_layout('home/test', $data);
} 