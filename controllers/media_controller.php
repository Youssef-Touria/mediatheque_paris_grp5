<?php
/**
 * Contrôleur de gestion des médias
 */


/**
 * Page d'index du catalogue des médias
 */

function media_index() {
	$offset = 0;
	$limit = 20;
	if(isset($_GET['page']) && is_numeric($_GET['page']) && $_GET['page'] > 0) {
		$offset = (intval($_GET['page']) - 1) * $limit;
	}
	$results = search_medias('', null, null, $offset, $limit);
	$count = $results[0]['total'] ?? 0;
	$data = [
		'title' => 'Médias',
		'count' => $count,
		'content' => $results,
		'query' => ['action' => 'media/search', 'search_text' => '', 'type' => '', 'selected_genre' => ''],
		'pages' => ceil(($count ?? 0) / $limit)
	];

	load_view_with_layout('media/index', $data);
}

function media_catalogue() {
	media_index();
}


function media_search($type = '', $query = '') {
	if (is_post()) {
		$query = clean_input(post('search', ''));
		$type = clean_input(post('type', ''));
		$genre = clean_input(post('genre', ''));
		$query = generate_slug($query);
		$type = generate_slug($type);
		$link = !empty($type) ? $type . '/' . $query : $query;
		redirect('media/search/' . $link . (empty($genre) ? '' : '?genre=' .$genre));
	}
	$type = strtolower(trim($type));
	if (!in_array($type, ['book', 'movie', 'videogame'])) {
		$query = $type;
		$type = '';
	}
	$query = slug_to_string($query);
	$offset = 0;
	$limit = 20;
	if(isset($_GET['page']) && is_numeric($_GET['page']) && $_GET['page'] > 0) {
		$offset = (intval($_GET['page']) - 1) * $limit;
	}
	$genre = clean_input(get('genre', ''));
	$results = search_medias($query, $type, $genre, $offset, $limit);
	$count = $results[0]['total'] ?? 0;
	$pages = ceil(($count ?? 0) / $limit);

	$data = [
		'title' => 'Résultats de recherche',
		'content' => $results,
		'query' => ['action' => 'media/search', 'search_text' => $query, 'type' => $type, 'selected_genre' => $genre],
		'count' => $results[0]['total'] ?? 0,
		'pages' => $pages,
	];
	load_view_with_layout('media/index', $data);
}

// View media unique
function media_details($id = null){
	$id = intval($id);
	if ($id <= 0) {
		set_flash('error', 'Média invalide');
		redirect('media/index');
		return;
	}

	$media = get_media_by_id($id);
	if(!$media){
		set_flash('error','Media non valide');
		redirect('media/index');
		return;
	}

	switch($media['type']){
		case'book':
			$details = get_book_details($id);
			if ($details){
				$media=$details;
			}
			break;
		case'movie':
			$details = get_movie_details($id);
			if ($details){
				$media = $details;
				}
			break;
		case 'videogame':
			$details = get_game_details($id);
			if($details){
				$media = $details;
			}
			break;
	}
	 $data = [
		'title' => $media['title'],
		'media' => $media
	];

	load_view_with_layout('media/details',$data);
}
