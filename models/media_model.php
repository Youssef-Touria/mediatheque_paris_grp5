<?php
//adùinistration 

// voir stastitis global 
function get_media_statistics()
{
	$stats = [];
	$query = "SELECT type, COUNT(*) as total FROM medias GROUP BY type ORDER BY type";
	$results = db_select($query);

	$stats['by_type'] = [];
	foreach ($results as $result) {
		$stats['by_type'][$result['type']] = $result['total'];
	}
	$query_total = "SELECT COUNT(*) as total FROM medias";
	$total_result = db_select_one($query_total);
	$stats['total_medias'] = $total_result['total'] ?? 0;
	$query_available = "SELECT 
                         COUNT(CASE WHEN stock > 0 THEN 1 END) as available,
                         COUNT(CASE WHEN stock = 0 THEN 1 END) as out_of_stock
                       FROM medias";
	$availability = db_select_one($query_available);
	$stats['available'] = $availability['available'] ?? 0;
	$stats['out_of_stock'] = $availability['out_of_stock'] ?? 0;
	return $stats;
}


//  gestion des images


/**
 * Vérifie le fichier uploadé (taille, type MIME), renomme le fichier de façon unique,
 * crée le dossier de destination si nécessaire, déplace le fichier et met à jour
 * la base de données. Redimensionne la taille de l'image.
 *
 * @param array $file Tableau $_FILES['...'] contenant le fichier uploadé.
 * @param int $media_id Identifiant du média auquel associer l'image.
 * @return string|false Nom du fichier enregistré en cas de succès, false sinon.
 */



function upload_media_image($file, $media_id = 0)
{
	if ($file['error'] !== UPLOAD_ERR_OK) {
		return false;
	}
	if ($file['size'] > 2097152) {
		return false;
	}
	$allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
	$finfo = finfo_open(FILEINFO_MIME_TYPE);
	$mime_type = finfo_file($finfo, $file['tmp_name']);
	finfo_close($finfo);
	if (!in_array($mime_type, $allowed_types)) {
		return false;
	}
	$extension = pathinfo($file['name'], PATHINFO_EXTENSION);
	$new_filename = 'media_' . $media_id . '_' . time() . '.' . $extension;
	$upload_path = COVER_PATH . $new_filename;
	if (!file_exists(COVER_PATH)) {
		mkdir(COVER_PATH, 0755, true);
	}
	if (move_uploaded_file($file['tmp_name'], $upload_path)) {
		resize_image($upload_path, 300, 400);
		return $new_filename;
	}
	return false;
}


/**
 * Supprime l'image associée à un média.
 * @param int $media_id Identifiant du média associé à l'image.
 * @return bool True si la suppression a réussi (DB mise à jour), false sinon.
 */

function delete_media_image($media_id)
{
	$media = get_media_by_id($media_id);

	if ($media && !empty($media['image'])) {
		$file_path = 'uploads/covers/' . $media['image'];
		if (file_exists($file_path)) {
			unlink($file_path);
		}

		$query = "UPDATE medias SET image = NULL WHERE id = ?";
		return db_execute($query, [$media_id]);
	}

	return false;
}


/**
 * Remplace l'image associée à un média par une nouvelle.
 * @param array $file Tableau $_FILES['...'] contenant le fichier uploadé.
 * @param int $media_id Identifiant du média (image) qui est conserné
 * @return string|false Nom du nouveau fichier image en cas de succès, false sinon.
 */

function replace_media_image($file, $media_id)
{
	$media = get_media_by_id($media_id);
	$old_image = $media['image'] ?? null;
	$new_image = upload_media_image($file, $media_id);
	if ($new_image && $old_image) {
		$old_path = 'uploads/covers/' . $old_image;
		if (file_exists($old_path)) {
			unlink($old_path);
		}
	}

	return $new_image;
}



/**
 * Redimensionne une image selon une largeur et hauteur maximales.
 *
 * Conserve le ratio de l’image originale. Si l’image est déjà
 * plus petite que les dimensions maximales, aucun redimensionnement
 * n’est effectué. Gère uniquement les  formats JPEG, PNG et GIF.
 *
 * @param string $file_path Chemin du fichier image à redimensionner (sera écrasé).
 * @param int $max_width Largeur maximale (défaut 300).
 * @param int $max_height Hauteur maximale (défaut 400).
 * @return bool True si l’opération a réussi ou si aucun redimensionnement n’était nécessaire, false sinon.
 */


function resize_image($file_path, $max_width = 300, $max_height = 400)
{
	list($width, $height, $type) = getimagesize($file_path);
	$ratio = min($max_width / $width, $max_height / $height);
	if ($ratio >= 1) {
		return true;
	}
	$new_width = round($width * $ratio);
	$new_height = round($height * $ratio);
	switch ($type) {
		case IMAGETYPE_JPEG:
			$source = imagecreatefromjpeg($file_path);
			break;
		case IMAGETYPE_PNG:
			$source = imagecreatefrompng($file_path);
			break;
		case IMAGETYPE_GIF:
			$source = imagecreatefromgif($file_path);
			break;
		default:
			return false;
	}
	$resized = imagecreatetruecolor($new_width, $new_height);
	if ($type == IMAGETYPE_PNG || $type == IMAGETYPE_GIF) {
		imagecolortransparent($resized, imagecolorallocatealpha($resized, 0, 0, 0, 127));
		imagealphablending($resized, false);
		imagesavealpha($resized, true);
	}
	imagecopyresampled($resized, $source, 0, 0, 0, 0, $new_width, $new_height, $width, $height);
	switch ($type) {
		case IMAGETYPE_JPEG:
			imagejpeg($resized, $file_path, 90);
			break;
		case IMAGETYPE_PNG:
			imagepng($resized, $file_path, 9);
			break;
		case IMAGETYPE_GIF:
			imagegif($resized, $file_path);
			break;
	}
	imagedestroy($source);
	imagedestroy($resized);
	return true;
}


/**
 * Crée une miniature  pour un média existant.
 *
 * Copie l’image originale depuis `uploads/covers/` vers `uploads/thumbs/`
 * puis la redimensionne aux dimensions 150x200 pixels maximum en conservant le ratio.
 *
 * @param int $media_id Identifiant du média concerné.
 * @return bool True si la miniature a été créée avec succès, false sinon.
 */


function create_thumbnail($media_id)
{
	$media = get_media_by_id($media_id);

	if (!$media || empty($media['image'])) {
		return false;
	}
	$source_path = 'uploads/covers/' . $media['image'];
	if (!file_exists($source_path)) {
		return false;
	}
	if (!file_exists('uploads/thumbs/')) {
		mkdir('uploads/thumbs/', 0755, true);
	}
	$thumb_path = 'uploads/thumbs/' . $media['image'];
	copy($source_path, $thumb_path);
	resize_image($thumb_path, 150, 200);
	return true;
}

// avoir le chemin de l'image ou l'image par défaut
function get_media_image_path($media_id, $thumbnail = false)
{
	$media = get_media_by_id($media_id);
	if ($media && !empty($media['image'])) {
		if ($thumbnail) {
			$path = 'uploads/thumbs/' . $media['image'];
			if (!file_exists($path)) {
				create_thumbnail($media_id);
			}
			return $path;
		} else {
			return 'uploads/covers/' . $media['image'];
		}
	}
	if ($media) {
		switch ($media['type']) {
			case 'book':
				return 'images/default_book.jpg';
			case 'movie':
				return 'images/default_movie.jpg';
			case 'game':
				return 'images/default_game.jpg';
		}
	}
	return 'images/default.jpg';
}



/**
 * Valide un fichier uploadé en tant qu'image.
 *
 * Vérification  des erreurs d'upload, la taille, le type MIME et les dimensions minimales.
 *
 * @param array $file Tableau $_FILES['...'] qui contiennent les infos du fichier.
 * @return string[] Tableau des messages d'erreurs (vide si le fichier est valide).
 */


function validate_image_file($file)
{
	$errors = [];
	if ($file['error'] !== UPLOAD_ERR_OK) {
		switch ($file['error']) {
			case UPLOAD_ERR_INI_SIZE:
			case UPLOAD_ERR_FORM_SIZE:
				$errors[] = "Le fichier est trop volumineux";
				break;
			case UPLOAD_ERR_NO_FILE:
				$errors[] = "Aucun fichier n'a été envoyé";
				break;
			default:
				$errors[] = "Erreur lors de l'upload";
		}
		return $errors;
	}
	if ($file['size'] > 2097152) {
		$errors[] = "Le fichier ne doit pas dépasser 2 Mo";
	}
	$allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
	$finfo = finfo_open(FILEINFO_MIME_TYPE);
	$mime_type = finfo_file($finfo, $file['tmp_name']);
	finfo_close($finfo);

	if (!in_array($mime_type, $allowed_types)) {
		$errors[] = "Format non supporté. Utilisez JPG, PNG ou GIF";
	}

	list($width, $height) = getimagesize($file['tmp_name']);
	if ($width < 100 || $height < 100) {
		$errors[] = "L'image doit faire au moins 100x100 pixels";
	}
	return $errors;
}





// fonctionalité média générique



/**
 * Récupère une liste de médias depuis la base de données.
 *
 * Permet de paginer les résultats et de filtrer par type de média.
 *
 * @param int $offset Décalage pour la pagination (par défaut 0).
 * @param int $limit Nombre maximum de résultats à retourner (par défaut 20).
 * @param string|null $type Type de média à filtrer ou null pour tous.
 * @return array Liste des médias sous forme de tableau.
 */


function get_all_medias($offset = 0, $limit = 20, $type = null)
{
	$query = "SELECT * FROM medias";
	$params = [];

	if ($type) {
		$query .= " WHERE type = ?";
		$params[] = $type;
	}

	$query .= " ORDER BY title ASC LIMIT ? OFFSET ?";
	$params[] = $limit;
	$params[] = $offset;

	return db_select($query, $params);
}

// Compte le nombre total de mediea dans la base de donné

function get_total_medias_count()
{
	$query = "SELECT COUNT(*) as total FROM medias";
	$result = db_select_one($query);
	return $result['total'] ?? 0;
}


// Classement nombre de médias total par type

function get_medias_count_by_type()
{
	$query = "SELECT type, COUNT(*) as total FROM medias GROUP BY type";
	return db_select($query);
}

/**
 * Récupère un média par son identifiant.
 *
 * @param int $id Identifiant unique du média.
 * @return array|null Tableau contenant les données du média, ou null si non trouvé.
 */


function get_media_by_id($id)
{
	$query = "SELECT * FROM medias WHERE id = ?";
	return db_select_one($query, [$id]);
}


/**
 * Récupère un média par son titre exact.
 * @param string $title Titre exact du média recherché.
 * @return array|null Tableau du média, ou null si aucun résultat.
 */


function get_media_by_title($title)
{
	$query = "SELECT * FROM medias WHERE title = ?";
	return db_select_one($query, [$title]);
}



/**
 * Vérifie si un média existe en base de données via son identifiant.
 *
 * @param int $media_id Identifiant du média à vérifier.
 * @return bool True si le média existe, false sinon.
 */


function media_exists($media_id)
{
	$query = "SELECT COUNT(*) as total FROM medias WHERE id = ?";
	$result = db_select_one($query, [$media_id]);
	return $result && $result['total'] > 0;
}


/**
 * Recherche le nombre disponible en stock d'un média
 * @param int $media_id Identifian du média récherché 
 * @return int|false Nombre d'exemplaires en stock, ou false si le média n'existe pas
 */


function get_media_stock($media_id)
{
	$query = "SELECT stock FROM medias WHERE id = ?";
	$result = db_select_one($query, [$media_id]);
	return $result['stock'] ?? 0;
}



/**
 * Récupère les médias selon leur disponibilité en stock et, optionnellement, leur type.
 *
 * @param bool $available True pour les médias disponibles (stock > 0), false pour les indisponibles (stock = 0).
 * @param string|null $type Filtrer par type de média (ex. "book", "movie", "videogame"), ou null pour tous.
 * @return array Liste des médias sous forme de tableau 
 */


function get_medias_by_availability($available = true, $type = null)
{
	if ($available) {
		$query = "SELECT * FROM medias WHERE stock > 0";
	} else {
		$query = "SELECT * FROM medias WHERE stock = 0";
	}
	$params = [];

	if ($type) {
		$query .= " AND type = ?";
		$params[] = $type;
	}

	$query .= " ORDER BY title ASC";
	return db_select($query, $params);
}


//Vérifié les media qui ont un pret actif  (utile avant suppretion)

function media_has_active_loans($media_id)
{
	$query = "SELECT COUNT(*) as total FROM loans WHERE media_id = ? AND status = 'ongoing'";
	$result = db_select_one($query, [$media_id]);
	return $result && $result['total'] > 0;
}

/**
 * Recherche des médias par titre et, optionnellement, par type.
 *
 * Effectue une recherche partielle  sur le titre.
 *
 * @param string $search Terme de recherche à rechercher dans le titre.
 * @param string|null $type Filtrer par type de media, ou null pour tous.
 * @param string|null $genre Filtrer par genre, ou null pour tous.
 * @param int|0 $offset Offset de départ pour la pagination, 0 par défaut.
 * @param int|20 $limit Limite de résultat pour la pagination, 20 par défaut.
 * @return array Liste des médias correspondants sous forme de tableau .
 */


function search_medias($search = '', $type = null, $genre = null, $offset = 0, $limit = 20)
{
	$query = 'SELECT  c.total, m.* FROM medias m, (SELECT count(*) total FROM medias ';
	$query_buffer = 'WHERE title LIKE ?';
	$params = ['%' . $search . '%'];
	if (!empty($type)) {
		$query_buffer .= ' AND type = ?';
		$params[] = $type;
	}
	if (!empty($genre)) {
		$query_buffer .= ' AND genre LIKE ?';
		$params[] = '%' . $genre . ',%';
	}

	$query .= $query_buffer . ') c ' . $query_buffer;
	$params = array_merge($params, $params);
	$query .= ' ORDER BY title ASC LIMIT ? OFFSET ?';
	$params[] = $limit;
	$params[] = $offset;

	return db_select($query, $params);
}



/**
 * Récupère les médias selon leur genre et, optionnellement, leur type.
 *
 * @param string $genre Genre du média à rechercher .
 * @param string|null $type Filtrer par type de média, ou null pour tous.
 * @return array Liste des médias correspondants sous forme de tableau.
 */



function get_medias_by_genre($genre, $type = null)
{
	$query = "SELECT * FROM medias WHERE genre = ?";
	$params = [$genre];
	if ($type) {
		$query .= " AND type = ?";
		$params[] = $type;
	}
	$query .= " ORDER BY title ASC";
	return db_select($query, $params);
}




/**
 * Met à jour les informations d'un média dans la base de données.
 *
 * Si une nouvelle image est fournie, elle sera également mise à jour.
 *
 * @param int $id Identifiant du média à mettre à jour.
 * @param string $title Nouveau titre du média.
 * @param string $genre Nouveau genre du média.
 * @param int $year Année du média.
 * @param int $stock Nombre d'exemplaires disponibles.
 * @param string|null $image Nom du fichier image (optionnel).
 * @return bool True si la mise à jour a réussi, false sinon.
 */


function update_media($id, $title, $genre, $year, $stock, $image = null)
{
	if ($image !== null) {
		$query = "UPDATE medias SET title = ?, genre = ?, year = ?, stock = ?, cover_image = ? WHERE id = ?";
		return db_execute($query, [$title, $genre, $year, $stock, $image, $id]);
	} else {
		$query = "UPDATE medias SET title = ?, genre = ?, year = ?, stock = ? WHERE id = ?";
		return db_execute($query, [$title, $genre, $year, $stock, $id]);
	}
}



/**
 * Crée un nouveau média dans la base de données.
 *
 * @param string $title Titre du média.
 * @param string $type Type du média .
 * @param string $genre Genre du média.
 * @param int $year Année de publication ou sortie.
 * @param int $stock Nombre d'exemplaires disponibles (defaut 1).
 * @param string $image Nom du fichier image associé (optionnel, par défaut vide).
 * @return int|false ID du média créé en cas de succès, false en cas d'échec.
 */


function create_media($title, $type, $genre, $year, $stock = 1, $image = '')
{
	$query = "INSERT INTO medias (title, type, genre, year, stock, cover_image)
	VALUES (?, ?, ?, ?, ?, ?)";
	if (db_execute($query, [$title, $type, $genre, $year, $stock, $image])) {
		return db_last_insert_id();
	}

	return false;
}

/**
 * supprime un media 
 * @param int $id Identifian du media à supprimer 
 * @return bool True si la suppression a réussi, false sinon.
 */

function delete_media($id)
{
	$query = "DELETE FROM medias WHERE id = ?";
	return db_execute($query, [$id]);
}


//pour  les livres


/**
 * Récupère les informations détaillées d'un livre spécifique.
 * @param int $media_id Identifiant du livre à récupérer.
 * @return array|null Tableau  contenant les détails du livre, ou null si non trouvé.
 */

function get_book_details($media_id)
{
	$query = "SELECT m.*, b.author, b.isbn, b.pages, b.summary
	FROM medias m
	JOIN books b ON m.id = b.media_id
	WHERE m.id = ? AND m.type = 'book'";

	return db_select_one($query, [$media_id]);
}


// Recherche par auteur
function get_all_authors()
{
	$query = "SELECT DISTINCT author FROM books ORDER BY author ASC";
	$results = db_select($query);

	$authors = [];
	foreach ($results as $result) {
		$authors[] = $result['author'];
	}
	return $authors;
}



/**
 * Récupère une liste de livres avec pagination.
 * @param int $limit Nombre maximum de résultats à retourner ( défaut 20).
 * @param int $offset Décalage pour la pagination ( défaut 0).
 * @return array Liste des livres sous forme de tableau.
 */


function get_all_books($limit = 20, $offset = 0)
{
	$query = "SELECT m.*, b.author, b.isbn, b.pages, b.summary
	FROM medias m
	JOIN books b ON m.id = b.media_id
	WHERE m.type = 'book'
	ORDER BY m.title ASC
	LIMIT ? OFFSET ?";

	return db_select($query, [$limit, $offset]);
}



/**
 * Crée un nouveau livre dans la base de données.
 * @param string $title Titre du livre.
 * @param string $author Auteur du livre.
 * @param string $isbn ISBN du livre.
 * @param string $genre Genre du livre.
 * @param int $year Année de publication.
 * @param int $pages Nombre de pages.
 * @param string $summary Résumé du livre.
 * @param int $stock Nombre d'exemplaires disponibles (par défaut 1).
 * @param string $image Nom du fichier image associé (optionnel, par défaut vide).
 * @return int|false ID du livre créé en cas de succès, false sinon.
 */



function create_book($title, $author, $isbn, $genre, $year, $pages, $summary, $stock = 1, $image = '')
{
	$media_id = create_media($title, 'book', $genre, $year, $stock, $image);
	if ($media_id) {
		$query = "INSERT INTO books (media_id, author, isbn, pages, summary)
		VALUES (?, ?, ?, ?, ?)";

		if (db_execute($query, [$media_id, $author, $isbn, $pages, $summary])) {
			return $media_id;
		} else {

			delete_media($media_id);
		}
	}

	return false;
}


/**
 * Met à jour les informations d'un livre existant.
 *
 * @param int $media_id Identifiant du livre à mettre à jour.
 * @param string $title Nouveau titre du livre.
 * @param string $author Nouvel auteur.
 * @param string $isbn Nouvel ISBN.
 * @param string $genre Nouveau genre.
 * @param int $year Nouvelle année de publication.
 * @param int $pages Nombre de pages.
 * @param string $summary Nouveau résumé.
 * @param int $stock Nouveau nombre d'exemplaires disponibles.
 * @param string|null $image Nom du fichier image à mettre à jour .
 * @return bool True si la mise à jour a réussi, false sinon.
 */


function update_book($media_id, $title, $author, $isbn, $genre, $year, $pages, $summary, $stock, $image = null)
{
	// Vérifier unicité ISBN (sauf pour ce livre)
	$query = "SELECT media_id FROM books WHERE isbn = ? AND media_id != ?";
	$existing = db_select_one($query, [$isbn, $media_id]);

	if ($existing) {
		// ISBN déjà utilisé par un autre livre
		return false;
	}

	// Mise à jour dans la table medias
	$media_updated = update_media($media_id, $title, $genre, $year, $stock, $image);

	if ($media_updated) {
		// Mise à jour dans la table books
		$query = "UPDATE books SET author = ?, isbn = ?, pages = ?, summary = ? WHERE media_id = ?";
		return db_execute($query, [$author, $isbn, $pages, $summary, $media_id]);
	}

	return false;
}

/**
 * Vérifie si un ISBN est déjà utilisé par un autre livre
 * @param string $isbn
 * @param int|null $exclude_id ID du média à exclure (utile lors de l'update)
 * @return bool
 */
function isbn_exists($isbn, $exclude_id = null) {
    $query = "SELECT COUNT(*) as total 
              FROM books b 
              JOIN medias m ON b.media_id = m.id 
              WHERE b.isbn = ?";
    $params = [$isbn];

    if ($exclude_id) {
        $query .= " AND m.id != ?";
        $params[] = $exclude_id;
    }

    $result = db_select_one($query, $params);
    return $result && $result['total'] > 0;
}


// FILM

/**
 * Récupère les informations détaillées d'un film spécifique.
 * @param int $media_id Identifiant du film à récupérer.
 * @return array|null Tableau  contenant les détails du film, ou null si non trouvé.
 */


function get_movie_details($media_id)
{
	$query = "SELECT m.*, mo.director, mo.duration, mo.rating, mo.synopsis
	FROM medias m
	JOIN movies mo ON m.id = mo.media_id
	WHERE m.id = ? AND m.type = 'movie'";

	return db_select_one($query, [$media_id]);
}


/**
 * Récupère la liste distincte des réalisateurs de films.
 *
 * @param int $offset Décalage pour la pagination (défaut 0). 
 * @param int $limit Nombre maximum de réalisateurs à retourner ( défaut 20). 
 * @return string[] Liste des noms de réalisateurs triés par ordre alphabétique.
 */


function get_all_directors($offset = 0, $limit = 20)
{
	$query = "SELECT DISTINCT director FROM movies ORDER BY director ASC";
	$results = db_select($query);
	$directors = [];
	foreach ($results as $result) {
		$directors[] = $result['director'];
	}
	return $directors;
}


/**
 * Récupère une liste de films avec pagination.
 * @param int $limit Nombre maximum de résultats à retourner ( défaut 20).
 * @param int $offset Décalage pour la pagination ( défaut 0).
 * @return array Liste des films sous forme de tableau .
 */


function get_all_movies($limit = 20, $offset = 0)
{
	$query = "SELECT m.*, mo.director, mo.duration, mo.rating, mo.synopsis
	FROM medias m
	JOIN movies mo ON m.id = mo.media_id
	WHERE m.type = 'movie'
	ORDER BY m.title ASC
	LIMIT ? OFFSET ?";

	return db_select($query, [$limit, $offset]);
}


/**
 * Crée un nouveau film dans la base de données.
 *
 * Cette fonction crée d'abord l'enregistrement dans `medias`, puis
 * insère les détails spécifiques du film dans `movies`. Si l'insertion
 * dans `movies` échoue, le média créé est supprimé pour éviter les orphelins.
 *
 * @param string $title Titre du film.
 * @param string $director Nom du réalisateur.
 * @param string $genre Genre du film.
 * @param int $year Année de sortie.
 * @param int $duration Durée du film en minutes.
 * @param float $rating Note ou évaluation du film.
 * @param string $synopsis Synopsis du film.
 * @param int $stock Nombre d'exemplaires disponibles ( défaut 1).
 * @param string $image Nom du fichier image associé (optionnel, par défaut vide).
 * @return int|false ID du film créé en cas de succès, false sinon.
 */


function create_movie($title, $director, $genre, $year, $duration, $rating, $synopsis, $stock = 1, $image = '')
{

	$media_id = create_media($title, 'movie', $genre, $year, $stock, $image);

	if ($media_id) {

		$query = "INSERT INTO movies (media_id, director, duration, rating, synopsis)
		VALUES (?, ?, ?, ?, ?)";

		if (db_execute($query, [$media_id, $director, $duration, $rating, $synopsis])) {
			return $media_id;
		} else {

			delete_media($media_id);
		}
	}

	return false;
}


/**
 * Met à jour les informations d'un film existant.
 * @param int $media_id Identifiant du film à mettre à jour.
 * @param string $title Nouveau titre du film.
 * @param string $director Nouveau réalisateur.
 * @param string $genre Nouveau genre.
 * @param int $year Nouvelle année de sortie.
 * @param int $duration Nouvelle durée du film en minutes.
 * @param float $rating Nouvelle note ou évaluation.
 * @param string $synopsis Nouveau synopsis.
 * @param int $stock Nouveau nombre d'exemplaires disponibles.
 * @param string|null $image Nom du fichier image à mettre à jour (optionnel).
 * @return bool True si la mise à jour a réussi, false sinon.
 */


function update_movie($media_id, $title, $director, $genre, $year, $duration, $rating, $synopsis, $stock, $image = null)
{
	$media_updated = update_media($media_id, $title, $genre, $year, $stock, $image);
	if ($media_updated) {
		$query = "UPDATE movies SET director = ?, duration = ?, rating = ?, synopsis = ? WHERE media_id = ?";
		return db_execute($query, [$director, $duration, $rating, $synopsis, $media_id]);
	}
	return false;
}


// JEUX VIDEO


/**
 * Récupère les informations détaillées d'un film spécifique.
 * @param int $media_id Identifiant du jeu à récupérer.
 * @return array|null Tableau  contenant les détails du film, ou null si non trouvé.
 */

function get_game_details($media_id)
{
	$query = "SELECT m.*, v.publisher, v.platform, v.min_age, v.description
	FROM medias m
	JOIN videogames v ON m.id = v.media_id
	WHERE m.id = ? AND m.type = 'videogame'";

	return db_select_one($query, [$media_id]);
}


/**
 * Récupère une liste de jeux avec pagination.
 * @param int $limit Nombre maximum de résultats à retourner ( défaut 20).
 * @param int $offset Décalage pour la pagination ( défaut 0).
 * @return array Liste des jeux sous forme de tableau .
 */


function get_all_games($limit = 20, $offset = 0)
{
	$query = "SELECT m.*, v.publisher, v.platform, v.min_age, v.description
	FROM medias m
	JOIN videogames v ON m.id = v.media_id
	WHERE m.type = 'videogame'
	ORDER BY m.title ASC
	LIMIT ? OFFSET ?";

	return db_select($query, [$limit, $offset]);
}



/**
 * Met à jour les informations d'un jeu vidéo existant.
 * @param int $media_id Identifiant du jeu à mettre à jour.
 * @param string $title Nouveau titre du jeu.
 * @param string $publisher Nouveau éditeur.
 * @param string $platform Nouvelle plateforme.
 * @param string $genre Nouveau genre.
 * @param int $year Nouvelle année de sortie.
 * @param int $min_age Âge minimum recommandé.
 * @param string $description Nouvelle description du jeu.
 * @param int $stock Nouveau nombre d'exemplaires disponibles.
 * @param string|null $image Nom du fichier image à mettre à jour (optionnel).
 * @return bool True si la mise à jour a réussi, false sinon.
 */


function update_game($media_id, $title, $publisher, $platform, $genre, $year, $min_age, $description, $stock, $image = null)
{

	$media_updated = update_media($media_id, $title, $genre, $year, $stock, $image);

	if ($media_updated) {

		$query = "UPDATE videogames SET publisher = ?, platform = ?, min_age = ?, description = ? WHERE media_id = ?";
		return db_execute($query, [$publisher, $platform, $min_age, $description, $media_id]);
	}
	return false;
}


/**
 * Crée un nouveau jeu vidéo dans la base de données.
 * @param string $title Titre du jeu.
 * @param string $publisher Nom de l'éditeur.
 * @param string $platform Plateforme du jeu.
 * @param string $genre Genre du jeu.
 * @param int $year Année de sortie.
 * @param int $min_age Âge minimum recommandé.
 * @param string $description Description du jeu.
 * @param int $stock Nombre d'exemplaires disponibles ( défaut 1).
 * @param string $image Nom du fichier image associé (optionnel, par défaut vide).
 * @return int|false ID du jeu créé en cas de succès, false sinon.
 */


function create_game($title, $publisher, $platform, $genre, $year, $min_age, $description, $stock = 1, $image = '')
{

	$media_id = create_media($title, 'videogame', $genre, $year, $stock, $image);

	if ($media_id) {

		$query = "INSERT INTO videogames (media_id, publisher, platform, min_age, description)
		VALUES (?, ?, ?, ?, ?)";

		if (db_execute($query, [$media_id, $publisher, $platform, $min_age, $description])) {
			return $media_id;
		} else {

			delete_media($media_id);
		}
	}

	return false;
}

/**
 * Sort un tableau du nombre de médias par type
 * @return array
 */
function count_medias_by_type()
{
	$query = "SELECT type, COUNT(*) as total FROM medias GROUP BY type";
	return db_select($query);
}
