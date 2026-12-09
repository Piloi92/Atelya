<?php /* Variables : $titre, $contenu, $erreur, $csrf. */ ?>
<?php require __DIR__ . "/entete.php"; ?>
<?php $actif = "mentions"; require __DIR__ . "/admin_menu.php"; ?>
<h1><?= htmlspecialchars($titre) ?></h1>

<?php if (isset($_GET["ok"])): ?>
  <p role="status" class="succes">Mentions légales enregistrées.</p>
<?php endif; ?>

<?php if ($erreur !== ""): ?>
  <p role="alert" class="erreur"><?= htmlspecialchars($erreur) ?></p>
<?php endif; ?>

<p><a href="index.php?cible=mentions" target="_blank">Voir la page publique ↗</a></p>

<form class="form-admin" action="index.php?cible=mentions&amp;fonction=modifier" method="POST">
  <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">

  <label for="contenu">Texte des mentions légales</label>
  <textarea id="contenu" name="contenu" rows="20" aria-describedby="aide-texte" required><?= htmlspecialchars($contenu) ?></textarea>
  <?php require __DIR__ . "/aide_texte_legal.php"; ?>

  <button type="submit">Enregistrer</button>
</form>
<?php require __DIR__ . "/pied.php"; ?>
