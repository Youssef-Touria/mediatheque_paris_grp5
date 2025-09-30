<?php
// Valeurs GET (pour conserver la sélection entre deux recherches)
// Données dynamiques du contrôleur
// Pour l’instant, $genres n’est pas encore alimenté par le back.
// → Lead dev : prévoir un $data['genres'] = get_all_genres(); dans media_controller.php
$genres = $genres ?? [];
?>

<div class="search-container">
  <form method="post" action="<?= url($action) ?>">
    <div class="search-row">

      <!-- Champ texte (recherche libre) -->
      <div class="input-wrapper">
        <input
          type="text"
          name="search"
          placeholder="Rechercher un média..."
          value="<?= esc($search_text) ?>"
          class="form-input"
        >
      </div>

      <!-- Select Type (valeurs figées car la liste ne change jamais) -->
      <select name="type" class="form-select">
        <option value="">Tous types</option>
        <option value="book" <?= $type==='book'?'selected':''; ?>>Livres</option>
        <option value="movie" <?= $type==='movie'?'selected':''; ?>>Films</option>
        <option value="videogame" <?= $type==='videogame'?'selected':''; ?>>Jeux vidéo</option>
      </select>

      <!-- Select Genre (dynamique dès que le back alimente $genres) -->
      <select name="genre" class="form-select">
        <option value="">Tous genres</option>
        <?php if (!empty($genres)): ?>
          <?php foreach ($genres as $genre): ?>
            <option value="<?= esc($genre) ?>" <?= $selected_genre===$genre?'selected':''; ?>>
              <?= ucfirst(esc($genre)) ?>
            </option>
          <?php endforeach; ?>
        <?php else: ?>
          <!-- ⚠️ Front provisoire tant que $genres n’est pas branché -->
          <option disabled>(Genres non chargés)</option>
        <?php endif; ?>
      </select>

      <!-- Bouton rechercher -->
      <button type="submit" class="btn-search">
        <i class="fas fa-magnifying-glass"></i> Rechercher
      </button>

    </div>
  </form>
</div>
