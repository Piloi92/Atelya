<?php require __DIR__ . "/entete.php"; ?>

<div class="auth auth-seule">
  <section class="auth-carte">
    <h1>Mot de passe oublié ?</h1>

<?php if ($envoye): ?>
    <p class="succes" role="status">
      Si un compte existe avec cette adresse, un e-mail vient de lui être envoyé.
      Le lien qu'il contient est valable 1 heure.
    </p>

    <?php if ($lienDemo !== ""): ?>
      <!-- Affiché seulement en local quand l'e-mail n'a pas pu partir (voir le contrôleur) -->
      <p class="erreur">
        Mode test : l'e-mail n'a pas pu être envoyé depuis cet ordinateur.<br>
        <a class="auth-lien" href="<?= htmlspecialchars($lienDemo) ?>">Ouvrir le lien de réinitialisation</a>
      </p>
    <?php endif; ?>

    <p><a class="auth-lien" href="index.php?cible=utilisateurs&amp;fonction=connexion">← Retour à la connexion</a></p>

<?php else: ?>
    <p>Indiquez l'adresse e-mail de votre compte. Vous recevrez un lien pour choisir un nouveau mot de passe.</p>

    <?php if ($erreur !== ""): ?>
      <p class="erreur" role="alert"><?= htmlspecialchars($erreur) ?></p>
    <?php endif; ?>

    <form class="auth-formulaire" action="index.php?cible=utilisateurs&amp;fonction=mot_de_passe_oublie" method="post" novalidate>
      <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
      <div class="auth-champ">
        <label for="email">Adresse e-mail</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>"
               placeholder="vous@exemple.fr" autocomplete="email" required>
      </div>
      <button type="submit" class="auth-bouton">Recevoir le lien</button>
    </form>

    <p class="auth-note">Ne communiquez jamais votre mot de passe, ni dans la messagerie ni sur le forum.</p>
    <p><a class="auth-lien" href="index.php?cible=utilisateurs&amp;fonction=connexion">← Retour à la connexion</a></p>
<?php endif; ?>
  </section>
</div>

<?php require __DIR__ . "/pied.php"; ?>
