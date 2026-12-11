<?php /* Gestion des événements – liste. Variables : $titre, $evenements, $succes, $csrf, $estAdmin. */ ?>
<?php require __DIR__ . "/entete.php"; ?>
<section class="gestion-ateliers">
<h1><?= htmlspecialchars($titre) ?></h1>
<p><?= htmlspecialchars($estAdmin ? t("mes_ateliers_intro_admin") : t("mes_ateliers_intro")) ?></p>

<?php if ($succes !== ""): ?>
  <p class="succes" role="status"><?= htmlspecialchars($succes) ?></p>
<?php endif; ?>

<p><a class="btn-contact" href="index.php?cible=mes_ateliers&amp;fonction=ajouter">+ <?= htmlspecialchars(t("mes_ateliers_bouton_ajouter")) ?></a></p>

<?php if (empty($evenements)): ?>
  <p><?= htmlspecialchars(t("mes_ateliers_aucun")) ?></p>
<?php else: ?>
  <div class="table-defilement">
  <table class="table-admin">
    <thead>
      <tr>
        <th scope="col"><?= htmlspecialchars(t("mes_ateliers_col_titre")) ?></th>
        <th scope="col"><?= htmlspecialchars(t("mes_ateliers_col_date")) ?></th>
        <th scope="col"><?= htmlspecialchars(t("mes_ateliers_col_ville")) ?></th>
        <?php if ($estAdmin): ?><th scope="col"><?= htmlspecialchars(t("mes_ateliers_col_artisan")) ?></th><?php endif; ?>
        <th scope="col"><?= htmlspecialchars(t("mes_ateliers_col_inscrits")) ?></th>
        <th scope="col"><?= htmlspecialchars(t("mes_ateliers_col_prix")) ?></th>
        <th scope="col"><?= htmlspecialchars(t("mes_ateliers_col_statut")) ?></th>
        <th scope="col"><?= htmlspecialchars(t("mes_ateliers_col_actions")) ?></th>
      </tr>
    </thead>
    <tbody>
    <?php foreach ($evenements as $e): ?>
      <tr>
        <td>
          <strong><?= htmlspecialchars($e["titre"]) ?></strong><br>
          <small><?= htmlspecialchars(t("mes_ateliers_type_" . $e["type"])) ?></small>
        </td>
        <td><time datetime="<?= htmlspecialchars(date("Y-m-d\TH:i", strtotime($e["date_evenement"]))) ?>"><?= htmlspecialchars(date("d/m/Y H\hi", strtotime($e["date_evenement"]))) ?></time></td>
        <td><?= htmlspecialchars($e["ville"]) ?></td>
        <?php if ($estAdmin): ?><td><?= htmlspecialchars($e["prenom"] . " " . $e["nom_artisan"]) ?></td><?php endif; ?>
        <td><?= (int) $e["nb_inscrits"] ?> / <?= (int) $e["nb_places"] ?></td>
        <td><?= (float) $e["prix"] > 0 ? htmlspecialchars(number_format((float) $e["prix"], 2, ",", " ")) . " €" : htmlspecialchars(t("mes_ateliers_gratuit")) ?></td>
        <td><?= htmlspecialchars(t("mes_ateliers_statut_" . $e["statut"])) ?></td>
        <td>
          <div class="actions-ateliers">
          <a href="index.php?cible=mes_ateliers&amp;fonction=inscrits&amp;id=<?= (int) $e["id_evenement"] ?>"><?= htmlspecialchars(t("mes_ateliers_voir_inscrits")) ?></a>
          <a href="index.php?cible=mes_ateliers&amp;fonction=modifier&amp;id=<?= (int) $e["id_evenement"] ?>"><?= htmlspecialchars(t("mes_ateliers_modifier")) ?></a>
          <!-- Suppression : formulaire POST avec le jeton CSRF, confirmation demandée par js/mes_ateliers.js -->
          <form method="post" action="index.php?cible=mes_ateliers&amp;fonction=supprimer" class="form-suppression">
            <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
            <input type="hidden" name="id" value="<?= (int) $e["id_evenement"] ?>">
            <button type="submit"><?= htmlspecialchars(t("mes_ateliers_supprimer")) ?></button>
          </form>
          </div>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  </div>
<?php endif; ?>
</section>

<?php $clesJs = ["mes_ateliers_confirmer_suppression"]; require __DIR__ . "/textes_js.php"; ?>
<script src="js/mes_ateliers.js"></script>
<?php require __DIR__ . "/pied.php"; ?>
