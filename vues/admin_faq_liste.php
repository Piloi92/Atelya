<?php /* Variables : $titre, $questions, $succes. */ ?>
<?php require __DIR__ . "/entete.php"; ?>
<?php $actif = "faq"; require __DIR__ . "/admin_menu.php"; ?>
<h1><?= htmlspecialchars($titre) ?></h1>

<?php if ($succes !== ""): ?>
  <p class="succes"><?= htmlspecialchars($succes) ?></p>
<?php endif; ?>

<p><a class="btn-contact" href="index.php?cible=admin_faq&fonction=ajouter">+ Ajouter une question</a></p>

<?php if (empty($questions)): ?>
  <p>Aucune question pour le moment.</p>
<?php else: ?>
  <div class="table-defilement">
  <table class="table-admin">
    <thead>
      <tr><th>Ordre</th><th>Question</th><th>Réponse</th><th>Actions</th></tr>
    </thead>
    <tbody>
    <?php foreach ($questions as $q): ?>
      <tr>
        <td><?= (int) $q["ordre_affichage"] ?></td>
        <td><?= htmlspecialchars($q["question"]) ?></td>
        <td><?= htmlspecialchars(mb_strimwidth($q["reponse"], 0, 80, "…")) ?></td>
        <td>
          <a href="index.php?cible=admin_faq&fonction=modifier&id=<?= (int) $q["id_faq"] ?>">Modifier</a>
          <form method="post" action="index.php?cible=admin_faq&fonction=supprimer" style="display:inline"
                onsubmit="return confirm('Supprimer cette question ?');">
            <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
            <input type="hidden" name="id" value="<?= (int) $q["id_faq"] ?>">
            <button type="submit">Supprimer</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  </div>
<?php endif; ?>

<?php require __DIR__ . "/pied.php"; ?>
