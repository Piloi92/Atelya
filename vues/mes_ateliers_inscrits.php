<?php /* Gestion des événements – personnes inscrites. Variables : $titre, $evenement, $inscrits. */ ?>
<?php require __DIR__ . "/entete.php"; ?>
<section class="gestion-ateliers">
<h1><?= htmlspecialchars($titre) ?></h1>
<p><a href="index.php?cible=mes_ateliers">← <?= htmlspecialchars(t("mes_ateliers_retour")) ?></a></p>

<h2><?= htmlspecialchars($evenement["titre"]) ?></h2>
<p>
  <?= htmlspecialchars(date("d/m/Y H\hi", strtotime($evenement["date_evenement"]))) ?> ·
  <?= htmlspecialchars($evenement["ville"]) ?> ·
  <?= htmlspecialchars(str_replace(["{inscrits}", "{places}"], [(string) count($inscrits), (string) $evenement["nb_places"]], t("mes_ateliers_compteur_places"))) ?>
</p>

<?php if (empty($inscrits)): ?>
  <p><?= htmlspecialchars(t("mes_ateliers_aucun_inscrit")) ?></p>
<?php else: ?>
  <div class="table-defilement">
  <table class="table-admin">
    <thead>
      <tr>
        <th scope="col"><?= htmlspecialchars(t("mes_ateliers_col_nom")) ?></th>
        <th scope="col"><?= htmlspecialchars(t("mes_ateliers_col_email")) ?></th>
        <th scope="col"><?= htmlspecialchars(t("mes_ateliers_col_telephone")) ?></th>
        <th scope="col"><?= htmlspecialchars(t("mes_ateliers_col_date_inscription")) ?></th>
      </tr>
    </thead>
    <tbody>
    <?php foreach ($inscrits as $personne): ?>
      <tr>
        <td><?= htmlspecialchars($personne["prenom"] . " " . $personne["nom"]) ?></td>
        <td><a href="mailto:<?= htmlspecialchars($personne["email"]) ?>"><?= htmlspecialchars($personne["email"]) ?></a></td>
        <td><?= htmlspecialchars($personne["telephone"] ?? "—") ?></td>
        <td><?= htmlspecialchars(date("d/m/Y", strtotime($personne["date_inscription"]))) ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  </div>
<?php endif; ?>
</section>
<?php require __DIR__ . "/pied.php"; ?>
