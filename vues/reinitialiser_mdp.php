<?php require __DIR__ . "/entete.php"; ?>

<div class="auth auth-seule">
  <section class="auth-carte">
    <h1><?= htmlspecialchars(t("reinit_h1")) ?></h1>

<?php if (!$lienValide): ?>
    <p class="erreur" role="alert"><?= htmlspecialchars(t("reinit_lien_invalide")) ?></p>
    <p><a class="auth-bouton" href="index.php?cible=utilisateurs&amp;fonction=mot_de_passe_oublie"><?= htmlspecialchars(t("reinit_nouveau_lien")) ?></a></p>

<?php else: ?>
    <?php if (isset($erreurs["general"])): ?>
      <p class="erreur" role="alert"><?= htmlspecialchars($erreurs["general"]) ?></p>
    <?php endif; ?>

    <form class="auth-formulaire" id="formulaire-reinitialisation"
          action="index.php?cible=utilisateurs&amp;fonction=reinitialiser" method="post" novalidate>
      <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
      <!-- Le jeton du lien de l'e-mail, pour retrouver la demande -->
      <input type="hidden" name="jeton_lien" value="<?= htmlspecialchars($jetonLien) ?>">

      <div class="auth-champ">
        <label for="mot_de_passe"><?= htmlspecialchars(str_replace("{min}", (string) $longueurMin, t("reinit_mdp"))) ?></label>
        <div class="auth-mdp">
          <input type="password" id="mot_de_passe" name="mot_de_passe" minlength="<?= $longueurMin ?>"
                 autocomplete="new-password" aria-describedby="force-mdp erreur-mot_de_passe" required>
          <button type="button" class="auth-voir" aria-controls="mot_de_passe" aria-pressed="false"><?= htmlspecialchars(t("compte_voir")) ?></button>
        </div>
        <div class="auth-force" aria-hidden="true"><span></span></div>
        <p class="auth-note" id="force-mdp" aria-live="polite"></p>
        <?php if (isset($erreurs["mot_de_passe"])): ?>
          <p class="auth-erreur" id="erreur-mot_de_passe"><?= htmlspecialchars($erreurs["mot_de_passe"]) ?></p>
        <?php endif; ?>
      </div>

      <div class="auth-champ">
        <label for="confirmation"><?= htmlspecialchars(t("reinit_confirmation")) ?></label>
        <input type="password" id="confirmation" name="confirmation" autocomplete="new-password"
               aria-describedby="erreur-confirmation" required>
        <?php if (isset($erreurs["confirmation"])): ?>
          <p class="auth-erreur" id="erreur-confirmation"><?= htmlspecialchars($erreurs["confirmation"]) ?></p>
        <?php endif; ?>
      </div>

      <button type="submit" class="auth-bouton"><?= htmlspecialchars(t("reinit_bouton")) ?></button>
    </form>
<?php endif; ?>
  </section>
</div>

<?php $clesJs = ["compte_voir", "compte_masquer", "compte_force", "compte_force_faible", "compte_force_moyen",
                 "compte_force_bon", "compte_force_tres_bon", "compte_err_obligatoire", "compte_err_email",
                 "compte_err_mdp_court", "compte_err_mdp_differents", "inscription_err_siret", "inscription_err_cgu"];
      require __DIR__ . "/textes_js.php"; ?>
<script src="js/utilisateurs.js" defer></script>
<?php require __DIR__ . "/pied.php"; ?>
