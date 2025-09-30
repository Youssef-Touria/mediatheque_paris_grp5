<?php
// Modèle pour les utilisateurs

/**
 * Récupère un utilisateur par son email
 * @param string $email Adresse email de l'utilisateur
 * @return array|null Tableau qui représente  l'utilisateur ou null si non trouvé
 */

function get_user_by_email($email) {
	$query = "SELECT * FROM users WHERE email = ? LIMIT 1";
	return db_select_one($query, [$email]);
}

/**
 * Récupère un utilisateur par son ID
 * @param int $id Identifiant unique de l'utilisateur
 * @return array|null Tableau qui represente l'utilisateur ou null si non trouvé
 */

function get_user_by_id($id) {
	$query = "SELECT * FROM users WHERE id = ? LIMIT 1";
	return db_select_one($query, [$id]);
}

/**
 * Crée un nouvel utilisateur
 * @param string $nom Nom de famille
 * @param string $prenom Prénom
 * @param string $email Adresse email unique
 * @param string $password Mot de passe en clair (sera haché)
 * @return int|false ID du nouvel utilisateur si succès, sinon false
 */

function create_user($nom, $prenom, $email, $password) {
	$hashed_password = hash_password($password);
	$query = "INSERT INTO users (nom, prenom, email, password, created_at) VALUES (?, ?, ?, ?, NOW())";
	
	if (db_execute($query, [$nom, $prenom, $email, $hashed_password])) {
		return db_last_insert_id();
	}
	
	return false;
}

/**
 * Met à jour un utilisateur
 * @param int $id Identifiant unique de l'utilisateur
 * @param string $nom Nouveau nom
 * @param string $prenom Nouveau prénom
 * @param string $email Nouvelle adresse email
 * @return bool True si succès, sinon false
 */

function update_user($id, $nom, $prenom, $email) {
	$query = "UPDATE users SET nom = ?, prenom = ?, email = ?, updated_at = NOW() WHERE id = ?";
	return db_execute($query, [$nom, $prenom, $email, $id]);
}

/**
 * Met à jour le mot de passe d'un utilisateur
 * @param int $id Identifiant unique de l'utilisateur
 * @param string $password Nouveau mot de passe en clair 
 * @return bool True si succès, sinon false
 */

function update_user_password($id, $password) {
	$hashed_password = hash_password($password);
	$query = "UPDATE users SET password = ?, updated_at = NOW() WHERE id = ?";
	return db_execute($query, [$hashed_password, $id]);
}

/**
 * Supprime un utilisateur
 * @param int $id Identifiant unique de l'utilisateur
 * @return bool True si succès, sinon false
 */

function delete_user($id) {
	$query = "DELETE FROM users WHERE id = ?";
	return db_execute($query, [$id]);
}

/**
 * Récupère tous les utilisateurs
 * @param int|null $limit Nombre maximum d'utilisateurs à récupérer 
 * @param int $offset Décalage pour la pagination
 * @return array Liste des utilisateurs 
 */

function get_all_users($limit = null, $offset = 0) {
	$query = "SELECT * FROM users ORDER BY created_at DESC";
	
	if ($limit !== null) {
		$query .= " LIMIT $offset, $limit";
	}
	
	return db_select($query);
}

/**
 * Compte le nombre total d'utilisateurs
 * @return int Nombre d'utilisateurs qui sont enregistrés
 */

function count_users() {
	$query = "SELECT COUNT(*) as total FROM users";
	$result = db_select_one($query);
	return $result['total'] ?? 0;
}

/**
 * Vérifie si un email existe déjà dans la base
 * @param string $email Adresse email à vérifier
 * @param int|null $exclude_id ID d'un utilisateur à exclure
 * @return bool True si l'email existe déjà, sinon false
 */

function email_exists($email, $exclude_id = null) {
	$query = "SELECT COUNT(*) as count FROM users WHERE email = ?";
	$params = [$email];
	
	if ($exclude_id) {
		$query .= " AND id != ?";
		$params[] = $exclude_id;
	}
	
	$result = db_select_one($query, $params);
	return $result['count'] > 0;
}
