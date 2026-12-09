<?php /* Variables : $titre, $version, $contenu, $versions, $erreur, $csrf. */ ?>
<?php require_once __DIR__ . "/texte_legal.php"; ?>
<?php require __DIR__ . "/entete.php"; ?>
<?php $actif = "cgu"; require __DIR__ . "/admin_menu.php"; ?>
<h1><?= htmlspecialchars($titre) ?></h1>

<?php if (isset($_GET["ok"])): ?>
  <p role="status" class="succes">La nouvelle version des CGU est publiée.</p>
<?php endif; ?>

<?php if ($erreur !== ""): ?>
  <p role="alert" class="erreur"><?= htmlspecialchars($erreur) ?></p>
<?php endif; ?>

<p>Chaque publication crée une nouvelle version. Les anciennes versions sont gardées dans l'historique.
   <a href="index.php?cible=cgu" target="_blank">Voir la page publique ↗</a></p>

<form class="form-admin" action="index.php?cible=cgu&amp;fonction=modifier" method="POST">
  <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">

  <label for="version">Numéro de la nouvelle version</label>
  <input type="text" id="version" name="version" maxlength="20" value="<?= htmlspecialchars($version) ?>" required>

  <label for="contenu">Texte des CGU</label>
  <textarea id="contenu" name="contenu" rows="20" aria-describedby="aide-texte" required><?= htmlspecialchars($contenu) ?></textarea>
  <?php require __DIR__ . "/aide_texte_legal.php"; ?>

  <button type="submit">Publier la nouvelle version</button>
</form>

<h2>Historique des versions</h2>
<?php if ($versions === []): ?>
  <p>Aucune version publiée pour le moment.</p>
<?php else: ?>
  <table class="table-admin">
    <thead>
      <tr><th>Version</th><th>Publiée le</th></tr>
    </thead>
    <tbody>
<?php foreach ($versions as $i => $v): ?>
      <tr>
        <td><?= htmlspecialchars($v["version"]) ?><?= $i === 0 ? " (en ligne)" : "" ?></td>
        <td><?= htmlspecialchars(dateEnFrancais($v["date_publication"])) ?></td>
      </tr>
<?php endforeach; ?>
    </tbody>
  </table>
<?php endif; ?>
<?php require __DIR__ . "/pied.php"; ?>
