<?php
/* Page Contact. Variables : $titre, $champs, $erreurs, $envoye, $sujets, $messageMax, $csrf.
   $sujets contient des codes ("compte", "autre"…) ; le texte affiché vient de t("contact_sujet_" . code). */

// Affiche l'erreur d'un champ sous ce champ (si elle existe).
function erreurContact(array $erreurs, string $champ): void
{
    if (isset($erreurs[$champ])) {
        echo '<p class="auth-erreur" id="erreur-' . $champ . '">' . htmlspecialchars($erreurs[$champ]) . '</p>';
    }
}

// Ajoute aria-invalid="true" sur un champ en erreur (lu par les lecteurs d'écran, et coloré en CSS).
function invalide(array $erreurs, string $champ): string
{
    return isset($erreurs[$champ]) ? ' aria-invalid="true"' : "";
}

require __DIR__ . "/entete.php";
?>
<nav class="fil-ariane" aria-label="<?= htmlspecialchars(t("contact_fil_aria")) ?>">
  <ol>
    <li><a href="index.php"><?= htmlspecialchars(t("contact_fil_accueil")) ?></a></li>
    <li aria-current="page"><?= htmlspecialchars($titre) ?></li>
  </ol>
</nav>

<header class="contact-intro">
  <p class="page-legale-rubrique"><?= htmlspecialchars(t("contact_rubrique")) ?></p>
  <h1><?= htmlspecialchars(t("contact_h1")) ?></h1>
  <p><?= htmlspecialchars(t("contact_intro")) ?></p>
</header>

<div class="contact">
  <section class="auth-carte contact-formulaire">
<?php if ($envoye): ?>
    <h2><?= htmlspecialchars(t("contact_merci")) ?></h2>
    <p class="succes" role="status"><?= htmlspecialchars(t("contact_recu")) ?></p>
    <p><a class="auth-lien" href="index.php?cible=contact"><?= htmlspecialchars(t("contact_autre_message")) ?></a></p>
<?php else: ?>
    <h2><?= htmlspecialchars(t("contact_votre_message")) ?></h2>
    <p class="auth-note"><?= htmlspecialchars(t("contact_obligatoires")) ?></p>

    <?php if (isset($erreurs["general"])): ?>
      <p class="erreur" role="alert"><?= htmlspecialchars($erreurs["general"]) ?></p>
    <?php elseif ($erreurs !== []): ?>
      <p class="erreur" role="alert"><?= htmlspecialchars(t("contact_err_generale")) ?></p>
    <?php endif; ?>

    <form id="formulaire-contact" class="auth-formulaire" action="index.php?cible=contact" method="post" novalidate>
      <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">

      <!-- Champ piège anti-robot : caché aux humains, les robots le remplissent -->
      <div class="contact-piege" aria-hidden="true">
        <label for="site_web"><?= htmlspecialchars(t("contact_piege")) ?></label>
        <input type="text" id="site_web" name="site_web" tabindex="-1" autocomplete="off">
      </div>

      <div class="contact-ligne">
        <div class="auth-champ">
          <label for="nom"><?= htmlspecialchars(t("contact_nom")) ?></label>
          <input type="text" id="nom" name="nom" maxlength="100" autocomplete="name" required
                 value="<?= htmlspecialchars($champs["nom"]) ?>"<?= invalide($erreurs, "nom") ?>>
          <?php erreurContact($erreurs, "nom"); ?>
        </div>

        <div class="auth-champ">
          <label for="email"><?= htmlspecialchars(t("contact_email")) ?></label>
          <input type="email" id="email" name="email" maxlength="100" autocomplete="email" required
                 placeholder="<?= htmlspecialchars(t("contact_email_placeholder")) ?>"
                 value="<?= htmlspecialchars($champs["email"]) ?>"<?= invalide($erreurs, "email") ?>>
          <?php erreurContact($erreurs, "email"); ?>
        </div>
      </div>

      <div class="auth-champ">
        <label for="sujet"><?= htmlspecialchars(t("contact_sujet")) ?></label>
        <select id="sujet" name="sujet" required<?= invalide($erreurs, "sujet") ?>>
          <option value=""><?= htmlspecialchars(t("contact_sujet_choisir")) ?></option>
<?php foreach ($sujets as $sujet): ?>
          <option value="<?= $sujet ?>"<?= $champs["sujet"] === $sujet ? " selected" : "" ?>><?= htmlspecialchars(t("contact_sujet_" . $sujet)) ?></option>
<?php endforeach; ?>
        </select>
        <?php erreurContact($erreurs, "sujet"); ?>
      </div>

      <div class="auth-champ">
        <label for="message"><?= htmlspecialchars(t("contact_message")) ?></label>
        <textarea id="message" name="message" rows="7" maxlength="<?= $messageMax ?>" required
                  aria-describedby="compteur-message"<?= invalide($erreurs, "message") ?>><?= htmlspecialchars($champs["message"]) ?></textarea>
        <p class="contact-compteur" id="compteur-message"><?= htmlspecialchars(str_replace(["{nombre}", "{max}"], [(string) mb_strlen($champs["message"]), (string) $messageMax], t("contact_compteur"))) ?></p>
        <?php erreurContact($erreurs, "message"); ?>
      </div>

      <div class="auth-case">
        <input type="checkbox" id="consentement" name="consentement" required<?= invalide($erreurs, "consentement") ?>>
        <label for="consentement"><?= htmlspecialchars(t("contact_consentement_1")) ?> <a href="index.php?cible=mentions" target="_blank"><?= htmlspecialchars(t("contact_consentement_lien")) ?></a><?= htmlspecialchars(t("contact_consentement_2")) ?></label>
      </div>
      <?php erreurContact($erreurs, "consentement"); ?>

      <button type="submit" class="auth-bouton"><?= htmlspecialchars(t("contact_bouton")) ?></button>
    </form>
<?php endif; ?>
  </section>

  <aside class="contact-infos">
    <section class="contact-encart">
      <h2><?= htmlspecialchars(t("contact_avant_titre")) ?></h2>
      <p><?= htmlspecialchars(t("contact_avant_faq_1")) ?> <a href="index.php?cible=faq"><?= htmlspecialchars(t("contact_avant_faq_lien")) ?></a>.</p>
      <p><?= htmlspecialchars(t("contact_avant_artisan")) ?></p>
    </section>
    <section class="contact-encart">
      <h2>Atelya</h2>
      <address>
        <?= htmlspecialchars(t("contact_adresse")) ?><br>
        <a href="mailto:bonjour@atelya.fr">bonjour@atelya.fr</a>
      </address>
      <p class="auth-note"><?= htmlspecialchars(t("contact_delai")) ?></p>
    </section>
  </aside>
</div>

<?php $clesJs = ["contact_compteur", "contact_err_obligatoire", "contact_err_email",
                 "contact_err_message_court", "contact_err_consentement"];
      require __DIR__ . "/textes_js.php"; ?>
<script src="js/contact.js" defer></script>
<?php require __DIR__ . "/pied.php"; ?>
