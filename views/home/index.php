<?php // views/home/index.php ?>

<section class="hero">
  <video class="hero-video" autoplay muted loop playsinline>
    <source src="<?= url('assets/video/bg-hero.mp4') ?>" type="video/mp4">
    Votre navigateur ne supporte pas la vidéo HTML5.
  </video>

  <div class="hero-overlay">
    <div class="hero-content">
      <h1>Bienvenue dans notre médiathèque <span>JINT</span></h1>
      <p>
        Vous découvrirez un large choix de livres, films et jeux vidéo, car ici la culture se savoure sans modération. Nous espérons que vous apprécierez votre visite sur notre site. <br>Bonne découverte !<br>
      </p>
      <div class="hero-buttons">
        <a href="<?= url('media') ?>" class="btn btn-dark">Explorer le catalogue</a>
        <a href="<?= url('auth/register') ?>" class="btn btn-light">Devenir membre</a>
      </div>
    </div>
  </div>
</section>

<!-- === Nos collections === -->
<section class="collections">
  <div class="container">
    <h2>Nos collections</h2>
    <p class="subtitle">Explorez nos différentes collections et trouvez exactement ce que vous cherchez</p>

    <div class="collections-grid">
      <div class="collection-card">
        <div class="icon"><i class="fa-solid fa-book"></i></div>
        <h3>Livres</h3>
        <p>Romans, essais, biographies</p>
        <span class="count">25 000+</span>
      </div>
      <div class="collection-card">
        <div class="icon"><i class="fa-solid fa-film"></i></div>
        <h3>Films & Séries</h3>
        <p>DVD, Blu-ray et contenus numériques</p>
        <span class="count">8 000+</span>
      </div>
      <div class="collection-card">
        <div class="icon"><i class="fa-solid fa-gamepad"></i></div>
        <h3>Jeux vidéo</h3>
        <p>Console et jeux PC</p>
        <span class="count">1 200+</span>
      </div>
    </div>
  </div>
</section>

<section class="new">
  <div class="new-header">
    <h2>Nouveautés</h2>
  </div>

  <div class="new-grid">
    
    <!-- Livre 1 -->
    <div class="new-card">
      <img src="<?= url('file/cover/lost_kingdom.jpg?size=400') ?>" alt="Lost Kingdom">
    </div>

    <!-- Livre 2 -->
    <div class="new-card">
      <img src="<?= url('file/cover/brume_bois.jpg?size=400') ?>" alt="Brume Bois">
    </div>

    <!-- Film -->
    <div class="new-card">
      <img src="<?= url('file/cover/olivia_vohni.jpg?size=400') ?>" alt="Olivia Vohni">
    </div>

    <!-- Jeu vidéo -->
    <div class="new-card">
      <img src="<?= url('file/cover/treeworks.jpg?size=400') ?>" alt="Treeworks">
    </div>

  </div>

  <br>

  <div class="catalogue-link">
    <a href="<?= url('media') ?>" class="btn-new">Voir tout le catalogue</a>
  </div>
</section>



<!-- === Nos services === -->
<section class="services">
  <div class="container">
    <h2>Nos services</h2>
    <p class="subtitle">Profitez de tous nos services pour une expérience optimale</p>

    <div class="services-grid">
      <div class="service-card">
        <div class="icon"><i class="fa-regular fa-clock"></i></div>
        <h3>Horaires d'ouverture</h3>
        <p>Lun-Ven: 9h-19h<br>Sam: 10h-18h<br>Dim: 14h-18h</p>
      </div>
      <div class="service-card">
        <div class="icon"><i class="fa-solid fa-location-dot"></i></div>
        <h3>Localisation</h3>
        <p>Centre-ville<br>Accès transport en commun<br>Parking gratuit</p>
      </div>
      <div class="service-card">
        <div class="icon"><i class="fa-solid fa-wifi"></i></div>
        <h3>WiFi gratuit</h3>
        <p>Connexion haut débit<br>Accès illimité<br>Tous appareils</p>
      </div>
      <div class="service-card">
        <div class="icon"><i class="fa-regular fa-calendar"></i></div>
        <h3>Événements</h3>
        <p>Conférences<br>Ateliers</p>
      </div>
      <div class="service-card">
        <div class="icon"><i class="fa-solid fa-graduation-cap"></i></div>
        <h3>Espace étude</h3>
        <p>Salles silencieuses<br>Salles de groupe</p>
      </div>
      <div class="service-card">
        <div class="icon"><i class="fa-solid fa-mug-saucer"></i></div>
        <h3>Cafétéria</h3>
        <p>Boissons chaudes<br>Snacks</p>
      </div>
    </div>
  </div>
</section>
