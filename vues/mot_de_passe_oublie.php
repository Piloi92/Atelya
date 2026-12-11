<?php require __DIR__ . "/entete.php"; ?>

<div class="auth auth-seule">
  <section class="auth-carte">
    <h1><?= htmlspecialchars(t("mdp_oublie_h1")) ?></h1>

<?php if ($envoye): ?>
    <p class="succes" role="status"><?= htmlspecialchars(t("mdp_oublie_envoye")) ?></p>

    <?php if ($lienDemo !== ""): ?>
      <!-- Affiché seulement en local quand l'e-mail n'a pas pu partir (voir le contrôleur) -->
      <p class="erreur">
        <?= htmlspecialchars(t("mdp_oublie_mode_test")) ?><br>
        <a class="auth-lien" href="<?= htmlspecialchars($lienDemo) ?>"><?= htmlspecialchars(t("mdp_oublie_ouvrir_lien")) ?></a>
      </p>
    <?php endif; ?>

    <p><a class="auth-lien" href="index.php?cible=utilisateurs&amp;fonction=connexion"><?= htmlspecialchars(t("compte_retour_connexion")) ?></a></p>

<?php else: ?>
    <p><?= htmlspecialchars(t("mdp_oublie_intro")) ?></p>

    <?php if ($erreur !== ""): ?>
      <p class="erreur" role="alert"><?= htmlspecialchars($erreur) ?></p>
    <?php endif; ?>

    <form class="auth-formulaire" action="index.php?cible=utilisateurs&amp;fonction=mot_de_passe_oublie" method="post" novalidate>
      <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
      <div class="auth-champ">
        <label for="email"><?= htmlspecialchars(t("compte_email")) ?></label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>"
               placeholder="<?= htmlspecialchars(t("compte_email_placeholder")) ?>" autocomplete="email" required>
      </div>
      <button type="submit" class="auth-bouton"><?= htmlspecialchars(t("mdp_oublie_bouton")) ?></button>
    </form>

    <p class="auth-note"><?= htmlspecialchars(t("mdp_oublie_note")) ?></p>
    <p><a class="auth-lien" href="index.php?cible=utilisateurs&amp;fonction=connexion"><?= htmlspecialchars(t("compte_retour_connexion")) ?></a></p>
<?php endif; ?>
  </section>
</div>

<?php require __DIR__ . "/pied.php"; ?>
