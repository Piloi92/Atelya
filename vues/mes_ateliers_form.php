<?php /* Gestion des événements – formulaire ajouter / modifier.
   Variables : $titre, $evenement, $erreurs, $csrf, $modification, $id, $types, $clesJs. */ ?>
<?php require __DIR__ . "/entete.php"; ?>
<section class="gestion-ateliers">
<h1><?= htmlspecialchars($titre) ?></h1>
<p><a href="index.php?cible=mes_ateliers">← <?= htmlspecialchars(t("mes_ateliers_retour")) ?></a></p>

<?php if ($erreurs !== []): ?>
  <div class="erreur" role="alert">
    <ul>
    <?php foreach ($erreurs as $erreur): ?>
      <li><?= htmlspecialchars($erreur) ?></li>
    <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<!-- novalidate : on laisse js/mes_ateliers.js afficher nos propres messages (traduits) -->
<form method="post" class="form-admin form-atelier" id="formulaire-atelier" novalidate
      action="index.php?cible=mes_ateliers&amp;fonction=<?= $modification ? "modifier&amp;id=" . (int) $id : "ajouter" ?>">
  <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
  <p class="erreur-js erreur" id="erreur-atelier" role="alert" hidden></p>

  <label for="titre"><?= htmlspecialchars(t("mes_ateliers_champ_titre")) ?> *</label>
  <input type="text" id="titre" name="titre" maxlength="100" required
         value="<?= htmlspecialchars($evenement["titre"]) ?>">

  <label for="type"><?= htmlspecialchars(t("mes_ateliers_champ_type")) ?> *</label>
  <select id="type" name="type" required>
  <?php foreach ($types as $type): ?>
    <option value="<?= htmlspecialchars($type) ?>"<?= $evenement["type"] === $type ? " selected" : "" ?>><?= htmlspecialchars(t("mes_ateliers_type_" . $type)) ?></option>
  <?php endforeach; ?>
  </select>

  <label for="description"><?= htmlspecialchars(t("mes_ateliers_champ_description")) ?></label>
  <textarea id="description" name="description" rows="5"><?= htmlspecialchars($evenement["description"]) ?></textarea>

  <label for="date_evenement"><?= htmlspecialchars(t("mes_ateliers_champ_date")) ?> *</label>
  <input type="datetime-local" id="date_evenement" name="date_evenement" required
         value="<?= htmlspecialchars($evenement["date_evenement"]) ?>">

  <label for="adresse"><?= htmlspecialchars(t("mes_ateliers_champ_adresse")) ?> *</label>
  <input type="text" id="adresse" name="adresse" maxlength="150" required
         value="<?= htmlspecialchars($evenement["adresse"]) ?>">

  <label for="ville"><?= htmlspecialchars(t("mes_ateliers_champ_ville")) ?> *</label>
  <input type="text" id="ville" name="ville" maxlength="100" required
         value="<?= htmlspecialchars($evenement["ville"]) ?>">

  <fieldset>
    <legend><?= htmlspecialchars(t("mes_ateliers_champ_coordonnees")) ?></legend>
    <p class="aide"><?= htmlspecialchars(t("mes_ateliers_aide_coordonnees")) ?></p>
    <label for="latitude"><?= htmlspecialchars(t("mes_ateliers_champ_latitude")) ?></label>
    <input type="text" id="latitude" name="latitude" inputmode="decimal" placeholder="45.764043"
           value="<?= htmlspecialchars($evenement["latitude"]) ?>">
    <label for="longitude"><?= htmlspecialchars(t("mes_ateliers_champ_longitude")) ?></label>
    <input type="text" id="longitude" name="longitude" inputmode="decimal" placeholder="4.835659"
           value="<?= htmlspecialchars($evenement["longitude"]) ?>">
  </fieldset>

  <label for="nb_places"><?= htmlspecialchars(t("mes_ateliers_champ_places")) ?> *</label>
  <input type="number" id="nb_places" name="nb_places" min="1" max="10000" required
         value="<?= htmlspecialchars($evenement["nb_places"]) ?>">

  <label for="prix"><?= htmlspecialchars(t("mes_ateliers_champ_prix")) ?> *</label>
  <input type="number" id="prix" name="prix" min="0" step="0.01" required
         value="<?= htmlspecialchars($evenement["prix"]) ?>">

  <button type="submit" class="bouton"><?= htmlspecialchars($modification ? t("mes_ateliers_enregistrer") : t("mes_ateliers_bouton_ajouter")) ?></button>
  <a href="index.php?cible=mes_ateliers"><?= htmlspecialchars(t("mes_ateliers_annuler")) ?></a>
</form>
</section>

<?php require __DIR__ . "/textes_js.php"; ?>
<script src="js/mes_ateliers.js"></script>
<?php require __DIR__ . "/pied.php"; ?>
