<?php
// Variables reçues du contrôleur :
// $role ("client" ou "artisan"), $valeurs (champs déjà tapés), $erreurs (champ => message),
// $csrf, $paysAutorises, $longueurMin

// Affiche le message d'erreur d'un champ, s'il y en a un.
function erreurChamp(array $erreurs, string $champ): void
{
    if (isset($erreurs[$champ])) {
        echo '<p class="auth-erreur" id="erreur-' . $champ . '">' . htmlspecialchars($erreurs[$champ]) . '</p>';
    }
}

require __DIR__ . "/entete.php";
?>

<div class="auth">

  <section class="auth-visuel" aria-hidden="true">
<?php if ($role === "artisan"): ?>
    <p class="auth-surtitre"><?= htmlspecialchars(t("inscription_surtitre_artisan")) ?></p>
    <p class="auth-accroche"><?= htmlspecialchars(t("inscription_accroche_artisan")) ?></p>
    <div class="auth-image"></div>
    <p><?= htmlspecialchars(t("inscription_texte_artisan")) ?></p>
<?php else: ?>
    <p class="auth-surtitre"><?= htmlspecialchars(t("inscription_surtitre_client")) ?></p>
    <p class="auth-accroche"><?= htmlspecialchars(t("inscription_accroche_client")) ?></p>
    <div class="auth-image"></div>
    <p><?= htmlspecialchars(t("inscription_texte_client")) ?></p>
<?php endif; ?>
  </section>

  <section class="auth-carte">
    <!-- Onglets : de simples liens, la page se recharge avec le bon formulaire -->
    <nav class="auth-onglets" aria-label="<?= htmlspecialchars(t("inscription_onglets")) ?>">
      <a href="index.php?cible=utilisateurs&amp;fonction=inscription&amp;role=client"<?= $role === "client" ? ' aria-current="page"' : "" ?>><?= htmlspecialchars(t("inscription_onglet_client")) ?></a>
      <a href="index.php?cible=utilisateurs&amp;fonction=inscription&amp;role=artisan"<?= $role === "artisan" ? ' aria-current="page"' : "" ?>><?= htmlspecialchars(t("inscription_onglet_artisan")) ?></a>
    </nav>

    <h1><?= htmlspecialchars($titre) ?></h1>
    <p><?= htmlspecialchars(t("compte_obligatoires")) ?></p>

    <?php if ($erreurs !== []): ?>
      <p class="erreur" role="alert">
        <?= htmlspecialchars($erreurs["general"] ?? t("inscription_err_generale")) ?>
      </p>
    <?php endif; ?>

    <form class="auth-formulaire" id="formulaire-inscription"
          action="index.php?cible=utilisateurs&amp;fonction=inscription&amp;role=<?= $role ?>" method="post" novalidate>
      <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
      <input type="hidden" name="role" value="<?= $role ?>">

      <fieldset>
        <legend><?= htmlspecialchars(t($role === "artisan" ? "inscription_bloc_identite" : "inscription_bloc_infos")) ?></legend>

        <div class="auth-ligne">
          <div class="auth-champ">
            <label for="prenom"><?= htmlspecialchars(t("inscription_prenom")) ?></label>
            <input type="text" id="prenom" name="prenom" value="<?= htmlspecialchars($valeurs["prenom"]) ?>"
                   maxlength="50" autocomplete="given-name" aria-describedby="erreur-prenom" required>
            <?php erreurChamp($erreurs, "prenom"); ?>
          </div>
          <div class="auth-champ">
            <label for="nom"><?= htmlspecialchars(t("inscription_nom")) ?></label>
            <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($valeurs["nom"]) ?>"
                   maxlength="50" autocomplete="family-name" aria-describedby="erreur-nom" required>
            <?php erreurChamp($erreurs, "nom"); ?>
          </div>
        </div>

        <div class="auth-ligne">
          <div class="auth-champ">
            <label for="email"><?= htmlspecialchars(t("inscription_email")) ?></label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($valeurs["email"]) ?>"
                   maxlength="100" placeholder="<?= htmlspecialchars(t("compte_email_placeholder")) ?>" autocomplete="email" aria-describedby="erreur-email" required>
            <?php erreurChamp($erreurs, "email"); ?>
          </div>
          <div class="auth-champ">
            <label for="telephone"><?= htmlspecialchars(t("inscription_telephone")) ?></label>
            <input type="tel" id="telephone" name="telephone" value="<?= htmlspecialchars($valeurs["telephone"]) ?>"
                   maxlength="20" placeholder="<?= htmlspecialchars(t("inscription_telephone_placeholder")) ?>" autocomplete="tel" aria-describedby="erreur-telephone" required>
            <?php erreurChamp($erreurs, "telephone"); ?>
          </div>
        </div>

        <div class="auth-champ">
          <label for="mot_de_passe"><?= htmlspecialchars(str_replace("{min}", (string) $longueurMin, t("inscription_mdp"))) ?></label>
          <div class="auth-mdp">
            <input type="password" id="mot_de_passe" name="mot_de_passe" minlength="<?= $longueurMin ?>"
                   autocomplete="new-password" aria-describedby="force-mdp erreur-mot_de_passe" required>
            <button type="button" class="auth-voir" aria-controls="mot_de_passe" aria-pressed="false"><?= htmlspecialchars(t("compte_voir")) ?></button>
          </div>
          <!-- Rempli par js/utilisateurs.js pendant la frappe -->
          <div class="auth-force" aria-hidden="true"><span></span></div>
          <p class="auth-note" id="force-mdp" aria-live="polite"></p>
          <?php erreurChamp($erreurs, "mot_de_passe"); ?>
        </div>

        <div class="auth-champ">
          <label for="confirmation"><?= htmlspecialchars(t("inscription_confirmation")) ?></label>
          <input type="password" id="confirmation" name="confirmation" autocomplete="new-password"
                 aria-describedby="erreur-confirmation" required>
          <?php erreurChamp($erreurs, "confirmation"); ?>
        </div>
      </fieldset>

<?php if ($role === "artisan"): ?>
      <fieldset>
        <legend><?= htmlspecialchars(t("inscription_bloc_atelier")) ?></legend>

        <div class="auth-champ">
          <label for="nom_atelier"><?= htmlspecialchars(t("inscription_nom_atelier")) ?></label>
          <input type="text" id="nom_atelier" name="nom_atelier" value="<?= htmlspecialchars($valeurs["nom_atelier"]) ?>"
                 maxlength="100" placeholder="<?= htmlspecialchars(t("inscription_nom_atelier_placeholder")) ?>" autocomplete="organization">
          <?php erreurChamp($erreurs, "nom_atelier"); ?>
        </div>

        <div class="auth-champ">
          <label for="description_atelier"><?= htmlspecialchars(t("inscription_description")) ?></label>
          <textarea id="description_atelier" name="description_atelier" rows="3"
                    placeholder="<?= htmlspecialchars(t("inscription_description_placeholder")) ?>"><?= htmlspecialchars($valeurs["description_atelier"]) ?></textarea>
        </div>

        <div class="auth-champ">
          <label for="adresse"><?= htmlspecialchars(t("inscription_adresse")) ?></label>
          <input type="text" id="adresse" name="adresse" value="<?= htmlspecialchars($valeurs["adresse"]) ?>"
                 maxlength="255" placeholder="<?= htmlspecialchars(t("inscription_adresse_placeholder")) ?>" autocomplete="address-line1" aria-describedby="erreur-adresse" required>
          <?php erreurChamp($erreurs, "adresse"); ?>
        </div>

        <div class="auth-champ">
          <label for="complement_adresse"><?= htmlspecialchars(t("inscription_complement")) ?></label>
          <input type="text" id="complement_adresse" name="complement_adresse" value="<?= htmlspecialchars($valeurs["complement_adresse"]) ?>"
                 maxlength="255" placeholder="<?= htmlspecialchars(t("inscription_complement_placeholder")) ?>" autocomplete="address-line2">
        </div>

        <div class="auth-ligne">
          <div class="auth-champ">
            <label for="code_postal"><?= htmlspecialchars(t("inscription_code_postal")) ?></label>
            <input type="text" id="code_postal" name="code_postal" value="<?= htmlspecialchars($valeurs["code_postal"]) ?>"
                   maxlength="5" inputmode="numeric" placeholder="69002" autocomplete="postal-code" aria-describedby="erreur-code_postal" required>
            <?php erreurChamp($erreurs, "code_postal"); ?>
          </div>
          <div class="auth-champ">
            <label for="ville"><?= htmlspecialchars(t("inscription_ville")) ?></label>
            <input type="text" id="ville" name="ville" value="<?= htmlspecialchars($valeurs["ville"]) ?>"
                   maxlength="100" autocomplete="address-level2" aria-describedby="erreur-ville" required>
            <?php erreurChamp($erreurs, "ville"); ?>
          </div>
        </div>

        <div class="auth-ligne">
          <div class="auth-champ">
            <label for="pays"><?= htmlspecialchars(t("inscription_pays")) ?></label>
            <select id="pays" name="pays" autocomplete="country-name" aria-describedby="erreur-pays">
              <?php foreach ($paysAutorises as $pays): ?>
                <!-- La valeur envoyée reste "France", "Belgique"… (rangée en base) ; seul le texte affiché est traduit -->
                <option value="<?= htmlspecialchars($pays) ?>"<?= $pays === $valeurs["pays"] ? " selected" : "" ?>><?= htmlspecialchars(t("inscription_pays_" . strtolower($pays))) ?></option>
              <?php endforeach; ?>
            </select>
            <?php erreurChamp($erreurs, "pays"); ?>
          </div>
          <div class="auth-champ">
            <label for="siret"><?= htmlspecialchars(t("inscription_siret")) ?></label>
            <input type="text" id="siret" name="siret" value="<?= htmlspecialchars($valeurs["siret"]) ?>"
                   maxlength="17" inputmode="numeric" placeholder="123 456 789 00012" aria-describedby="aide-siret erreur-siret" required>
            <p class="auth-note" id="aide-siret"><?= htmlspecialchars(t("inscription_siret_aide")) ?></p>
            <?php erreurChamp($erreurs, "siret"); ?>
          </div>
        </div>
      </fieldset>
<?php endif; ?>

      <div class="auth-case">
        <input type="checkbox" id="cgu" name="cgu" aria-describedby="erreur-cgu" required>
        <label for="cgu"><?= htmlspecialchars(t("inscription_cgu_1")) ?> <a href="index.php?cible=cgu" target="_blank"><?= htmlspecialchars(t("inscription_cgu_lien")) ?></a> <?= htmlspecialchars(t("inscription_cgu_2")) ?></label>
      </div>
      <?php erreurChamp($erreurs, "cgu"); ?>

      <button type="submit" class="auth-bouton"><?= htmlspecialchars(t($role === "artisan" ? "inscription_bouton_artisan" : "inscription_bouton_client")) ?></button>
      <p><?= htmlspecialchars(t("inscription_deja")) ?> <a class="auth-lien" href="index.php?cible=utilisateurs&amp;fonction=connexion"><?= htmlspecialchars(t("inscription_se_connecter")) ?></a></p>
    </form>
  </section>

</div>

<?php $clesJs = ["compte_voir", "compte_masquer", "compte_force", "compte_force_faible", "compte_force_moyen",
                 "compte_force_bon", "compte_force_tres_bon", "compte_err_obligatoire", "compte_err_email",
                 "compte_err_mdp_court", "compte_err_mdp_differents", "inscription_err_siret", "inscription_err_cgu"];
      require __DIR__ . "/textes_js.php"; ?>
<script src="js/utilisateurs.js" defer></script>
<?php require __DIR__ . "/pied.php"; ?>
