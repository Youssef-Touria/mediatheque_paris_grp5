<?php
/**
 * Contrôleur pour la gestion des fichiers (images de couverture)
 */

/**
 * Vérifie si le fichier existe, sinon renvoie une erreur 404.
 * Vérifie le type MIME avec la librairie `finfo` pour empêcher l’exécution
 * de fichiers non-image déguisés.
 * Refuse tout format autre que JPEG, PNG ou GIF (sécurité).
 * Si un paramètre `size` est défini, redimensionne l’image proportionnellement
 * à la largeur demandée.
 * Sinon, renvoie l’image brute telle qu’elle est stockée.
 * Arrête l’exécution du script avec `exit()` pour éviter tout  parasitage.
 * @param string $filename Nom du fichier image.
 * @return void
 */

function file_cover($filename) {
	$filepath = COVER_PATH . '/' . $filename;
	if (!file_exists($filepath)) {
		http_response_code(404);
		exit();
	}

	$finfo = finfo_open(FILEINFO_MIME_TYPE);
	$mime_type = finfo_file($finfo, $filepath);
	finfo_close($finfo);
	$size = get('size');

	if (!in_array($mime_type, ['image/jpeg', 'image/png', 'image/gif'])) {
		http_response_code(406);
		exit();
	}
	if ($size) {
		// Redimensionner l'image servie si une taille est spécifiée
		$img = null;
		if ($mime_type === 'image/jpeg') {
			$img = imagecreatefromjpeg($filepath);
		}
		elseif ($mime_type === 'image/png') {
			$img = imagecreatefrompng($filepath);
		}
		elseif ($mime_type === 'image/gif') {
			$img = imagecreatefromgif($filepath);
		}
		if ($img) {
			$width = imagesx($img);
			$height = imagesy($img);
			$new_width = $size;
			$new_height = round(($height / $width) * $new_width);
			$resized_img = imagecreatetruecolor($new_width, $new_height);
			imagecopyresampled($resized_img, $img, 0, 0, 0, 0, $new_width, $new_height, $width, $height);
			header('Content-Type: ' . $mime_type);
			imagejpeg($resized_img);
		}

	}
	else {
		header('Content-Type: ' . $mime_type);
		header('Content-Length: ' . filesize($filepath));
		readfile($filepath);
		
	}
	exit();
}