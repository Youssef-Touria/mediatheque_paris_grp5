<?php
// Fonctions utilitaires

/**
 * Sécurise l'affichage d'une chaîne de caractères (protection XSS)
 * @param string $string Chaîne à sécuriser
 * @return string Chaîne échappée
 */

function escape($string) {
	return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

/**
 * Affiche une chaîne sécurisée (échappée)
 * @param string $string Chaîne à sécuriser
 * @return string Chaîne échappée
 */

function e($string) {
	echo escape($string);
}

/**
 * Retourne une chaîne sécurisée sans l'afficher
 * @param string $string Chaîne à sécuriser
 * @return string Chaîne échappée
 */

function esc($string) {
	return escape($string);
}

/**
 * Génère une URL absolue
 * @param string $path Chemin relatif
 * @param bool $admin Si true, utilise ADMIN_URL
 * @return string URL complète
 */

function url($path = '', $admin = false) {
	$base_url = rtrim($admin ? ADMIN_URL : BASE_URL, '/');
	$path = ltrim($path, '/');
	return $base_url . '/' . $path;
}


/**
 * Redirection HTTP
 * @param string $path Chemin relatif de redirection
 * @param bool $admin Si true, utilise ADMIN_URL
 * @return void
 */

function redirect($path = '', $admin = false) {
	$url = url($path, $admin);
	header("Location: $url");
	exit;
}


/**
 * Génère un token CSRF
 * @return string Token CSRF
 */

function csrf_token() {
	if (!isset($_SESSION['csrf_token'])) {
		$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
	}
	return $_SESSION['csrf_token'];
}

/**
 * Vérifie un token CSRF
 * @param string $token Token soumis
 * @return bool True si valide, sinon false
 */

function verify_csrf_token($token) {
	return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}


/**
 * Définit un message flash
 * @param string $type Type de message 
 * @param string $message Contenu du message
 * @return void
 */

function set_flash($type, $message) {
	$_SESSION['flash_messages'][$type][] = $message;
}



/**
 * Récupère et supprime les messages flash
 * @param string|null $type Type de message à récupérer ou null pour tous
 * @return array Messages flash récupérés
 */

function get_flash_messages($type = null) {
	if (!isset($_SESSION['flash_messages'])) {
		return [];
	}

	if ($type) {
		$messages = $_SESSION['flash_messages'][$type] ?? [];
		unset($_SESSION['flash_messages'][$type]);
		return $messages;
	}

	$messages = $_SESSION['flash_messages'];
	unset($_SESSION['flash_messages']);
	return $messages;
}


/**
 * Vérifie s'il y a des messages flash
 * @param string|null $type Type de message à vérifier ou null pour tous
 * @return bool True si des messages existent, sinon false
 */


function has_flash_messages($type = null) {
	if (!isset($_SESSION['flash_messages'])) {
		return false;
	}

	if ($type) {
		return !empty($_SESSION['flash_messages'][$type]);
	}

	return !empty($_SESSION['flash_messages']);
}


/**
 * Nettoie une chaîne de caractères
 * @param string $data Chaîne 
 * @return string Chaîne nettoyée
 */

function clean_input($data) {
	$data = trim($data);
	$data = stripslashes($data);
	$data = htmlspecialchars($data);
	return $data;
}


/**
 * Valide une adresse email
 * @param string $email Adresse email à valider
 * @return bool True si valide, sinon false
 */


function validate_email($email) {
	return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}



/**
 * Génère un mot de passe sécurisé
 * @param int $length Longueur du mot de passe
 * @return string Mot de passe généré
 */


function generate_password($length = 12) {
	$characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ!@#$%^&*()';
	$password = '';
	for ($i = 0; $i < $length; $i++) {
		$password .= $characters[rand(0, strlen($characters) - 1)];
	}
	return $password;
}


/**
 * Hache un mot de passe
 * @param string $password Mot de passe en clair
 * @return string Hash du mot de passe
 */

function hash_password($password) {
	return password_hash($password, PASSWORD_DEFAULT);
}


/**
 * Vérifie un mot de passe
 * @param string $password Mot de passe en clair
 * @param string $hash Hash stocké
 * @return bool True si correspond, sinon false
 */

function verify_password($password, $hash) {
	return password_verify($password, $hash);
}

/**
 * Formate une date
 * @param string $date Date en texte 
 * @param string $format Format de sortie (défaut d/m/Y H:i)
 * @return string Date formatée
 */


function format_date($date, $format = 'd/m/Y H:i') {
	return date($format, strtotime($date));
}


/**
 * Vérifie si une requête est en POST
 * @return bool True si POST, sinon false
 */

function is_post() {
	return $_SERVER['REQUEST_METHOD'] === 'POST';
}

/**
 * Vérifie si une requête est en GET
 * @return bool True si GET, sinon false
 */

function is_get() {
	return $_SERVER['REQUEST_METHOD'] === 'GET';
}


/**
 * Retourne la valeur d'un paramètre POST
 * @param string $key Clé du paramètre
 * @param mixed $default Valeur par défaut si absent
 * @return mixed Valeur du paramètre ou défaut
 */

function post($key, $default = null) {
	return $_POST[$key] ?? $default;
}


/**
 * Retourne la valeur d'un paramètre GET
 * @param string $key Clé du paramètre
 * @param mixed $default Valeur par défaut si absent
 * @return mixed Valeur du paramètre ou défaut
 */

function get($key, $default = null) {
	return $_GET[$key] ?? $default;
}

/**
 * Vérifie si un utilisateur est connecté
 * @return bool True si connecté, sinon false
 */


function is_logged_in() {
	return isset($_SESSION['user_id']);
}

/**
 * Retourne l'ID de l'utilisateur connecté
 * @return int|null ID utilisateur ou null
 */

function current_user_id() {
	return $_SESSION['user_id'] ?? null;
}


/**
 * Formate un nombre
 * @param float|int $number Nombre à formater
 * @param int $decimals Nombre de décimales
 * @return string Nombre formaté
 */

function format_number($number, $decimals = 2) {
	return number_format($number, $decimals, ',', ' ');
}


/**
 * Génère un slug à partir d'une chaîne
 * @param string $string Chaîne 
 * @return string Slug généré
 */


function generate_slug($string) {
	$string = strtolower($string);
	$string = preg_replace('/[^a-z0-9\s-]/', '', $string);
	$string = preg_replace('/[\s-]+/', '-', $string);
	return trim($string, '-');
}


/**
 * Génère une chaine à partir d'un slug
 * @param string $slug Slug 
 * @return string Chaîne 
 */

function slug_to_string($slug) {
	$string = str_replace('-', ' ', $slug);
	return $string;
}

//Gestion media admin 

function generate_csrf_token() {
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    // Generate a 64-character hex token
    try {
        $token = bin2hex(random_bytes(32));
    } catch (Exception $e) {
        // fallback to openssl if random_bytes is not available
        $token = bin2hex(openssl_random_pseudo_bytes(32));
    }
    $_SESSION['csrf_token'] = $token;
    $_SESSION['csrf_token_time'] = time();
    return $token;
}