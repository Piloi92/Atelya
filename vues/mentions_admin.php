<?php require __DIR__ . "/entete.php"; ?>
<h1><?= htmlspecialchars($titre) ?></h1>

<?php if (isset($_GET["ok"])): ?>
  <p role="status" class="succes">Enregistré ✓</p>
<?php endif; ?>

<?php if ($erreur !== ""): ?>
  <p role="alert" class="erreur"><?= htmlspecialchars($erreur) ?></p>
<?php endif; ?>

<form class="form-admin" action="index.php?cible=mentions" method="POST">
  <input type="hidden" name="id_mention" value="<?= (int) $mentions["id_mention"] ?>">

  <label for="contenu">Texte des mentions légales</label>
  <textarea id="contenu" name="contenu" rows="15"><?= htmlspecialchars($mentions["contenu"]) ?></textarea>

  <button type="submit">Enregistrer</button>
</form>
<?php require __DIR__ . "/pied.php"; ?>