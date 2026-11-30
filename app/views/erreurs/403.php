<?php
/* Page « 403 – Accès refusé ». Affichée par erreur(403). */
$titre = 'Accès refusé';
?>
<div class="conteneur section etroit">
  <div class="carte erreur-page">
    <span class="erreur-emoji">🔒</span>
    <p class="erreur-code">403</p>
    <h1>Accès refusé</h1>
    <p class="muted">
      <?= e($message ?? "Vous n'avez pas les droits nécessaires pour accéder à cette page.") ?>
    </p>
    <div class="erreur-actions">
      <a href="<?= url('accueil') ?>" class="btn">Retour à l'accueil</a>
      <?php if (utilisateur()): ?>
        <a href="<?= url('espace') ?>" class="btn btn-contour">Mon espace</a>
      <?php else: ?>
        <a href="<?= url('connexion') ?>" class="btn btn-contour">Se connecter</a>
      <?php endif; ?>
    </div>
  </div>
</div>
