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
    <p class="auth-surtitre">Une place pour vos gestes</p>
    <p class="auth-accroche">Faites grandir votre atelier.</p>
    <div class="auth-image"></div>
    <p>Votre espace réunit vos produits, vos événements et les échanges avec vos clients.</p>
<?php else: ?>
    <p class="auth-surtitre">Bienvenue dans la maison</p>
    <p class="auth-accroche">Les belles histoires commencent ici.</p>
    <div class="auth-image"></div>
    <p>Un seul compte pour vos commandes, vos réservations et vos échanges avec les artisans.</p>
<?php endif; ?>
  </section>

  <section class="auth-carte">
    <!-- Onglets : de simples liens, la page se recharge avec le bon formulaire -->
    <nav class="auth-onglets" aria-label="Type de compte">
      <a href="index.php?cible=utilisateurs&amp;fonction=inscription&amp;role=client"<?= $role === "client" ? ' aria-current="page"' : "" ?>>Je suis client</a>
      <a href="index.php?cible=utilisateurs&amp;fonction=inscription&amp;role=artisan"<?= $role === "artisan" ? ' aria-current="page"' : "" ?>>Je suis artisan</a>
    </nav>

    <h1><?= htmlspecialchars($titre) ?></h1>
    <p>Les champs marqués d'un * sont obligatoires.</p>

    <?php if ($erreurs !== []): ?>
      <p class="erreur" role="alert">
        <?= htmlspecialchars($erreurs["general"] ?? "Certains champs sont à corriger, voir les messages en rouge.") ?>
      </p>
    <?php endif; ?>

    <form class="auth-formulaire" id="formulaire-inscription"
          action="index.php?cible=utilisateurs&amp;fonction=inscription&amp;role=<?= $role ?>" method="post" novalidate>
      <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
      <input type="hidden" name="role" value="<?= $role ?>">

      <fieldset>
        <legend><?= $role === "artisan" ? "01 · Votre identité" : "Vos informations" ?></legend>

        <div class="auth-ligne">
          <div class="auth-champ">
            <label for="prenom">Prénom *</label>
            <input type="text" id="prenom" name="prenom" value="<?= htmlspecialchars($valeurs["prenom"]) ?>"
                   maxlength="50" autocomplete="given-name" aria-describedby="erreur-prenom" required>
            <?php erreurChamp($erreurs, "prenom"); ?>
          </div>
          <div class="auth-champ">
            <label for="nom">Nom *</label>
            <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($valeurs["nom"]) ?>"
                   maxlength="50" autocomplete="family-name" aria-describedby="erreur-nom" required>
            <?php erreurChamp($erreurs, "nom"); ?>
          </div>
        </div>

        <div class="auth-ligne">
          <div class="auth-champ">
            <label for="email">Adresse e-mail *</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($valeurs["email"]) ?>"
                   maxlength="100" placeholder="vous@exemple.fr" autocomplete="email" aria-describedby="erreur-email" required>
            <?php erreurChamp($erreurs, "email"); ?>
          </div>
          <div class="auth-champ">
            <label for="telephone">Téléphone *</label>
            <input type="tel" id="telephone" name="telephone" value="<?= htmlspecialchars($valeurs["telephone"]) ?>"
                   maxlength="20" placeholder="06 12 34 56 78" autocomplete="tel" aria-describedby="erreur-telephone" required>
            <?php erreurChamp($erreurs, "telephone"); ?>
          </div>
        </div>

        <div class="auth-champ">
          <label for="mot_de_passe">Mot de passe * (<?= $longueurMin ?> caractères minimum)</label>
          <div class="auth-mdp">
            <input type="password" id="mot_de_passe" name="mot_de_passe" minlength="<?= $longueurMin ?>"
                   autocomplete="new-password" aria-describedby="force-mdp erreur-mot_de_passe" required>
            <button type="button" class="auth-voir" aria-controls="mot_de_passe" aria-pressed="false">Voir</button>
          </div>
          <!-- Rempli par js/utilisateurs.js pendant la frappe -->
          <div class="auth-force" aria-hidden="true"><span></span></div>
          <p class="auth-note" id="force-mdp" aria-live="polite"></p>
          <?php erreurChamp($erreurs, "mot_de_passe"); ?>
        </div>

        <div class="auth-champ">
          <label for="confirmation">Confirmer le mot de passe *</label>
          <input type="password" id="confirmation" name="confirmation" autocomplete="new-password"
                 aria-describedby="erreur-confirmation" required>
          <?php erreurChamp($erreurs, "confirmation"); ?>
        </div>
      </fieldset>

<?php if ($role === "artisan"): ?>
      <fieldset>
        <legend>02 · Votre atelier</legend>

        <div class="auth-champ">
          <label for="nom_atelier">Nom de l'atelier / nom commercial</label>
          <input type="text" id="nom_atelier" name="nom_atelier" value="<?= htmlspecialchars($valeurs["nom_atelier"]) ?>"
                 maxlength="100" placeholder="Le nom que vos clients découvriront" autocomplete="organization">
          <?php erreurChamp($erreurs, "nom_atelier"); ?>
        </div>

        <div class="auth-champ">
          <label for="description_atelier">Présentez votre atelier en quelques mots</label>
          <textarea id="description_atelier" name="description_atelier" rows="3"
                    placeholder="Votre savoir-faire, vos matières…"><?= htmlspecialchars($valeurs["description_atelier"]) ?></textarea>
        </div>

        <div class="auth-champ">
          <label for="adresse">Adresse postale *</label>
          <input type="text" id="adresse" name="adresse" value="<?= htmlspecialchars($valeurs["adresse"]) ?>"
                 maxlength="255" placeholder="Numéro et nom de la voie" autocomplete="address-line1" aria-describedby="erreur-adresse" required>
          <?php erreurChamp($erreurs, "adresse"); ?>
        </div>

        <div class="auth-champ">
          <label for="complement_adresse">Complément d'adresse</label>
          <input type="text" id="complement_adresse" name="complement_adresse" value="<?= htmlspecialchars($valeurs["complement_adresse"]) ?>"
                 maxlength="255" placeholder="Bâtiment, étage, lieu-dit…" autocomplete="address-line2">
        </div>

        <div class="auth-ligne">
          <div class="auth-champ">
            <label for="code_postal">Code postal *</label>
            <input type="text" id="code_postal" name="code_postal" value="<?= htmlspecialchars($valeurs["code_postal"]) ?>"
                   maxlength="5" inputmode="numeric" placeholder="69002" autocomplete="postal-code" aria-describedby="erreur-code_postal" required>
            <?php erreurChamp($erreurs, "code_postal"); ?>
          </div>
          <div class="auth-champ">
            <label for="ville">Ville *</label>
            <input type="text" id="ville" name="ville" value="<?= htmlspecialchars($valeurs["ville"]) ?>"
                   maxlength="100" autocomplete="address-level2" aria-describedby="erreur-ville" required>
            <?php erreurChamp($erreurs, "ville"); ?>
          </div>
        </div>

        <div class="auth-ligne">
          <div class="auth-champ">
            <label for="pays">Pays *</label>
            <select id="pays" name="pays" autocomplete="country-name" aria-describedby="erreur-pays">
              <?php foreach ($paysAutorises as $pays): ?>
                <option<?= $pays === $valeurs["pays"] ? " selected" : "" ?>><?= htmlspecialchars($pays) ?></option>
              <?php endforeach; ?>
            </select>
            <?php erreurChamp($erreurs, "pays"); ?>
          </div>
          <div class="auth-champ">
            <label for="siret">Numéro SIRET * (14 chiffres)</label>
            <input type="text" id="siret" name="siret" value="<?= htmlspecialchars($valeurs["siret"]) ?>"
                   maxlength="17" inputmode="numeric" placeholder="123 456 789 00012" aria-describedby="aide-siret erreur-siret" required>
            <p class="auth-note" id="aide-siret">Sur votre avis de situation Sirene.</p>
            <?php erreurChamp($erreurs, "siret"); ?>
          </div>
        </div>
      </fieldset>
<?php endif; ?>

      <div class="auth-case">
        <input type="checkbox" id="cgu" name="cgu" aria-describedby="erreur-cgu" required>
        <label for="cgu">J'accepte les <a href="index.php?cible=cgu" target="_blank">conditions générales d'utilisation</a> et la politique de confidentialité. *</label>
      </div>
      <?php erreurChamp($erreurs, "cgu"); ?>

      <button type="submit" class="auth-bouton"><?= $role === "artisan" ? "Créer mon compte artisan" : "Créer mon compte client" ?></button>
      <p>Déjà de la maison ? <a class="auth-lien" href="index.php?cible=utilisateurs&amp;fonction=connexion">Se connecter</a></p>
    </form>
  </section>

</div>

<script src="js/utilisateurs.js" defer></script>
<?php require __DIR__ . "/pied.php"; ?>
