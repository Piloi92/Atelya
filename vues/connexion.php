<?php require __DIR__ . "/entete.php"; ?>

<div class="auth">

  <section class="auth-visuel" aria-hidden="true">
    <p class="auth-surtitre"><?= htmlspecialchars(t("connexion_surtitre")) ?></p>
    <p class="auth-accroche"><?= htmlspecialchars(t("connexion_accroche")) ?></p>
    <div class="auth-image"></div>
    <p class="auth-citation"><?= htmlspecialchars(t("connexion_citation")) ?></p>
  </section>

  <section class="auth-carte">
    <h1><?= htmlspecialchars(t("connexion_h1")) ?></h1>
    <p><?= htmlspecialchars(t("connexion_intro")) ?></p>

    <?php if ($erreur !== ""): ?>
      <p class="erreur" role="alert"><?= htmlspecialchars($erreur) ?></p>
    <?php endif; ?>

    <form class="auth-formulaire" action="index.php?cible=utilisateurs&amp;fonction=connexion" method="post" novalidate>
      <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">

      <div class="auth-champ">
        <label for="email"><?= htmlspecialchars(t("compte_email")) ?></label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>"
               placeholder="<?= htmlspecialchars(t("compte_email_placeholder")) ?>" autocomplete="email" required>
      </div>

      <div class="auth-champ">
        <label for="mot_de_passe"><?= htmlspecialchars(t("connexion_mdp")) ?></label>
        <div class="auth-mdp">
          <input type="password" id="mot_de_passe" name="mot_de_passe" autocomplete="current-password" required>
          <button type="button" class="auth-voir" aria-controls="mot_de_passe" aria-pressed="false"><?= htmlspecialchars(t("compte_voir")) ?></button>
        </div>
        <a class="auth-lien auth-lien-droite" href="index.php?cible=utilisateurs&amp;fonction=mot_de_passe_oublie"><?= htmlspecialchars(t("connexion_mdp_oublie")) ?></a>
      </div>

      <button type="submit" class="auth-bouton"><?= htmlspecialchars(t("connexion_bouton")) ?></button>
    </form>

    <p class="auth-note"><?= htmlspecialchars(t("connexion_note")) ?></p>

    <hr class="auth-separation">

    <h2><?= htmlspecialchars(t("connexion_decouvrir")) ?></h2>
    <div class="auth-choix">
      <a class="auth-bouton auth-bouton-secondaire" href="index.php?cible=utilisateurs&amp;fonction=inscription&amp;role=client"><?= htmlspecialchars(t("connexion_creer_client")) ?></a>
      <a class="auth-bouton auth-bouton-secondaire" href="index.php?cible=utilisateurs&amp;fonction=inscription&amp;role=artisan"><?= htmlspecialchars(t("connexion_devenir_artisan")) ?></a>
    </div>
    <p><a class="auth-lien" href="index.php?cible=faq"><?= htmlspecialchars(t("connexion_aide")) ?></a></p>
  </section>

</div>

<?php $clesJs = ["compte_voir", "compte_masquer", "compte_force", "compte_force_faible", "compte_force_moyen",
                 "compte_force_bon", "compte_force_tres_bon", "compte_err_obligatoire", "compte_err_email",
                 "compte_err_mdp_court", "compte_err_mdp_differents", "inscription_err_siret", "inscription_err_cgu"];
      require __DIR__ . "/textes_js.php"; ?>
<script src="js/utilisateurs.js" defer></script>
<?php require __DIR__ . "/pied.php"; ?>
