<?php
/* Page « 404 – Page introuvable ». Affichée par erreur(404). */
$titre = 'Page introuvable';
?>
<div class="conteneur section etroit">
  <div class="carte erreur-page">
    <span class="erreur-emoji">🐾</span>
    <p class="erreur-code">404</p>
    <h1>Page introuvable</h1>
    <p class="muted">
      <?= e($message ?? "La page que vous cherchez n'existe pas ou a été déplacée.") ?>
    </p>
    <div class="erreur-actions">
      <a href="<?= url('accueil') ?>" class="btn">Retour à l'accueil</a>
      <a href="<?= url('annonces') ?>" class="btn btn-contour">Voir les annonces</a>
    </div>
  </div>
</div>
