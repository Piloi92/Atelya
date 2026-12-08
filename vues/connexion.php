<?php require __DIR__ . "/entete.php"; ?>

<div class="auth">

  <section class="auth-visuel" aria-hidden="true">
    <p class="auth-surtitre">Heureux de vous retrouver</p>
    <p class="auth-accroche">Le lien se cultive, au fil des jours.</p>
    <div class="auth-image"></div>
    <p class="auth-citation">Des mains. Des matières. Des histoires.</p>
  </section>

  <section class="auth-carte">
    <h1>Entrer dans mon espace</h1>
    <p>Client ou artisan, retrouvez vos objets, vos ateliers et vos conversations avec le même accès.</p>

    <?php if ($erreur !== ""): ?>
      <p class="erreur" role="alert"><?= htmlspecialchars($erreur) ?></p>
    <?php endif; ?>

    <form class="auth-formulaire" action="index.php?cible=utilisateurs&amp;fonction=connexion" method="post" novalidate>
      <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">

      <div class="auth-champ">
        <label for="email">Adresse e-mail</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>"
               placeholder="vous@exemple.fr" autocomplete="email" required>
      </div>

      <div class="auth-champ">
        <label for="mot_de_passe">Mot de passe</label>
        <div class="auth-mdp">
          <input type="password" id="mot_de_passe" name="mot_de_passe" autocomplete="current-password" required>
          <button type="button" class="auth-voir" aria-controls="mot_de_passe" aria-pressed="false">Voir</button>
        </div>
        <a class="auth-lien auth-lien-droite" href="index.php?cible=utilisateurs&amp;fonction=mot_de_passe_oublie">Mot de passe oublié ?</a>
      </div>

      <button type="submit" class="auth-bouton">Se connecter</button>
    </form>

    <p class="auth-note">Accès commun aux comptes clients et artisans.</p>

    <hr class="auth-separation">

    <h2>Vous découvrez Atelya ?</h2>
    <div class="auth-choix">
      <a class="auth-bouton auth-bouton-secondaire" href="index.php?cible=utilisateurs&amp;fonction=inscription&amp;role=client">Créer un compte client</a>
      <a class="auth-bouton auth-bouton-secondaire" href="index.php?cible=utilisateurs&amp;fonction=inscription&amp;role=artisan">Devenir artisan</a>
    </div>
    <p><a class="auth-lien" href="index.php?cible=faq">Besoin d'aide ? Questions fréquentes</a></p>
  </section>

</div>

<script src="js/utilisateurs.js" defer></script>
<?php require __DIR__ . "/pied.php"; ?>
