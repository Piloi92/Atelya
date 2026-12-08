<?php /* Variables : $titre, $faq, $erreur, $csrf, $modification, $id. */ ?>
<?php require __DIR__ . "/entete.php"; ?>
<h1><?= htmlspecialchars($titre) ?></h1>

<?php if ($erreur !== ""): ?>
  <p class="erreur"><?= htmlspecialchars($erreur) ?></p>
<?php endif; ?>

<form method="post" class="form-admin"
      action="index.php?cible=admin_faq&fonction=<?= $modification ? "modifier&id=" . (int) $id : "ajouter" ?>">
  <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">

  <label for="question">Question</label>
  <input type="text" id="question" name="question" maxlength="255" required
         value="<?= htmlspecialchars($faq["question"]) ?>">

  <label for="reponse">Réponse</label>
  <textarea id="reponse" name="reponse" rows="6" required><?= htmlspecialchars($faq["reponse"]) ?></textarea>

  <label for="ordre_affichage">Ordre d'affichage</label>
  <input type="number" id="ordre_affichage" name="ordre_affichage" min="1" required
         value="<?= (int) $faq["ordre_affichage"] ?>">

  <button type="submit"><?= $modification ? "Enregistrer" : "Ajouter" ?></button>
  <a href="index.php?cible=admin_faq&fonction=liste">Annuler</a>
</form>

<?php require __DIR__ . "/pied.php"; ?>
