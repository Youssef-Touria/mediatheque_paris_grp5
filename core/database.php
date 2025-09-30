<?php
// Fonctions de base de données

/**
 * Établit une connexion à la base de données
 */
function db_connect() {
	static $pdo = null;
	
	if ($pdo === null) {
		try {
			$dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
			$options = [
				PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
				PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
				PDO::ATTR_EMULATE_PREPARES => false,
			];
			$pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
		} catch (PDOException $e) {
			die("Erreur de connexion à la base de données : " . $e->getMessage());
		}
	}
	
	return $pdo;
}

/**
 * Exécute une requête SELECT
 * @param string $query Requête SQL avec paramètres préparés.
 * @param array $params Paramètres à lier à la requête. 
 * @return array Tableau de résultats sous forme de tableaux.
 */
function db_select($query, $params = []) {
	$pdo = db_connect();
	$stmt = $pdo->prepare($query);
	$stmt->execute($params);
	return $stmt->fetchAll();
}

/**
 * Exécute une requête SELECT pour un seul résultat
 * @param string $query Requête SQL avec paramètres préparés (ex. "SELECT * FROM medias WHERE id = ?").
 * @param array $params Paramètres à lier à la requête; 
 * @return array|null Tableau du premier résultat, ou null si aucun résultat
 */
function db_select_one($query, $params = []) {
	$pdo = db_connect();
	$stmt = $pdo->prepare($query);
	$stmt->execute($params);
	return $stmt->fetch();
}

/**
 * Exécute une requête INSERT, UPDATE ou DELETE
 * @param string $query Requête SQL avec paramètres préparés.
 * @param array $params Paramètres à lier à la requête
 * @return bool True si l'exécution a réussi, false sinon.
 */
function db_execute($query, $params = []) {
	$pdo = db_connect();
	$stmt = $pdo->prepare($query);
	return $stmt->execute($params);
}

/**
 * Retourne l'ID du dernier enregistrement inséré
 * @return string ID inséré (souvent un entier sous forme de chaîne).
 */

function db_last_insert_id() {
	$pdo = db_connect();
	return $pdo->lastInsertId();
}

/**
 * Commence une transaction
 * @return bool True si la transaction a bien démarré, False sinon.
 */
 
function db_begin_transaction() {
	$pdo = db_connect();
	return $pdo->beginTransaction();
}

/**
 * Valide une transaction
 * Applique définitivement toutes les requêtes SQL exécutées depuis 
 *  db_begin_transaction()`.
 * @return bool True si la validation réussit.
 */

function db_commit() {
	$pdo = db_connect();
	return $pdo->commit();
}

/**
 * Annule une transaction
 * Annule toutes les requêtes SQL exécutées depuis 
 * `db_begin_transaction()`.
 * @return bool True si le rollback a été effectué.
 */

function db_rollback() {
	$pdo = db_connect();
	return $pdo->rollBack();
} 