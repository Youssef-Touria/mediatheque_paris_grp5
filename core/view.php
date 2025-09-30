<?php
// Système de vues et templating

/**
 * Charge une vue avec des données
 * Les données passées ($data) sont extraites en variables disponibles dans la vue.
 * Cherche le fichier correspondant dans le répertoire des vues (VIEW_PATH).
 * Si la vue n'existe pas, interrompt l'exécution avec un message d'erreur.
 * @param string $view Nom du fichier de vue.
 * @param array $data Données à rendre disponibles dans la vue.
 */

function load_view($view, $data = []) {
	// Extraire les données en variables
	if (!empty($data)) {
		extract($data);
	}
	
	// Chemin vers le fichier de vue
	$view_file = VIEW_PATH . '/' . $view . '.php';
	
	// Vérifier si la vue existe
	if (!file_exists($view_file)) {
		die("Vue non trouvée : $view");
	}
	
	// Charger la vue
	require $view_file;
}

/**
 * Charge une vue avec un layout
 * Place la vue dans la variable `$content`.
 * Insère ensuite `$content` dans un layout défini (défaut `layouts/layout.php`).
 * @param string $view Nom de la vue.
 * @param array $data Données passées à la vue.
 * @param string $layout Nom du layout global (dans /views/layouts).
 */

function load_view_with_layout($view, $data = [], $layout = 'layout') {
	// Démarrer la capture de sortie
	ob_start();
	
	// Charger la vue
	load_view($view, $data);
	
	// Récupérer le contenu de la vue
	$content = ob_get_clean();
	
	// Ajouter le contenu aux données
	$data['content'] = $content;
	
	// Charger le layout
	load_view('layouts/' . $layout, $data);
}

/**
 * Inclut un partial
 * Charge le fichier depuis `/views/partials/`.
 * @param string $partial Nom du fichier partiel .
 * @param array $data Données à passer au partial.
 */

function include_partial($partial, $data = []) {
	// Extraire les données en variables
	if (!empty($data)) {
		extract($data);
	}
	
	// Chemin vers le fichier partial
	$partial_file = VIEW_PATH . '/partials/' . $partial . '.php';
	
	// Vérifier si le partial existe
	if (file_exists($partial_file)) {
		require $partial_file;
	}
}

/**
 * Affiche les messages flash
 * Les messages flash sont ajoutés via `set_flash()`.
 * Après affichage, les messages sont supprimés de la session.
 */

function flash_messages() {
	if (isset($_SESSION['flash_messages'])) {
		foreach ($_SESSION['flash_messages'] as $type => $messages) {
			if (is_array($messages)) {
				foreach ($messages as $message) {
					echo "<div class='alert alert-$type'>$message</div>";
				}
			} else {
				echo "<div class='alert alert-$type'>$messages</div>";
			}
		}
		unset($_SESSION['flash_messages']);
	}
} 