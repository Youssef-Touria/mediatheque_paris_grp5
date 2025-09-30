<?php // views/partials/footer.php ?>
<footer class="footer">
  <div class="container footer-grid">
    <!-- Logo + description -->
    <div>
      <h2 class="footer-logo"><i class="fa-solid fa-book-open"></i> Médiathèque</h2>
      <p>
        Plus qu’un simple lieu de prêt, notre médiathèque est un espace vivant où la culture,
        le savoir et la rencontre se rejoignent pour inspirer chaque visiteur.
      </p>
      <div class="socials">
        <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
        <a href="#"><i class="fa-brands fa-twitter"></i></a>
        <a href="#"><i class="fa-brands fa-instagram"></i></a>
      </div>
    </div>

    <!-- Liens utiles -->
    <div>
      <h3>Liens utiles</h3>
      <ul>
        <li><a href="<?= url() ?>">Accueil</a></li>
        <li><a href="<?= url('media') ?>">Catalogue</a></li>
        <li><a href="<?= url('media') ?>#nouveautes">Nouveautés</a></li>
        <li><a href="<?= url('home/contact') ?>">Contact</a></li>
      </ul>
    </div>

    <!-- Contact -->
    <div>
      <h3>Contact</h3>
      <p><i class="fa-solid fa-phone"></i> 01 47 25 36 90</p>
      <p><i class="fa-solid fa-envelope"></i> contact@mediatheque-jint.fr</p>
      <p><i class="fa-solid fa-location-dot"></i> 4 rue de la Méditerranée<br>92400 Courbevoie</p>
    </div>
  </div>

  <hr>
  <p class="footer-bottom">© <?= date('Y') ?> Médiathèque Municipale. Tous droits réservés.</p>
</footer>
