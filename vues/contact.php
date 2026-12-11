<?php
/* Page Contact. Variables : $titre, $champs, $erreurs, $envoye, $sujets, $messageMax, $csrf. */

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
<nav class="fil-ariane" aria-label="Fil d'Ariane">
  <ol>
    <li><a href="index.php">Accueil</a></li>
    <li aria-current="page"><?= htmlspecialchars($titre) ?></li>
  </ol>
</nav>

<header class="contact-intro">
  <p class="page-legale-rubrique">À votre écoute</p>
  <h1>Et si on en parlait ?</h1>
  <p>Une question sur une création, un événement ou votre compte ? L'équipe Atelya vous répond sous 48 h ouvrées.</p>
</header>

<div class="contact">
  <section class="auth-carte contact-formulaire">
<?php if ($envoye): ?>
    <h2>Merci, votre message est bien envoyé !</h2>
    <p class="succes" role="status">Nous l'avons reçu. Nous vous répondrons à l'adresse e-mail indiquée.</p>
    <p><a class="auth-lien" href="index.php?cible=contact">Envoyer un autre message</a></p>
<?php else: ?>
    <h2>Votre message</h2>
    <p class="auth-note">Les champs marqués d'un * sont obligatoires.</p>

    <?php if (isset($erreurs["general"])): ?>
      <p class="erreur" role="alert"><?= htmlspecialchars($erreurs["general"]) ?></p>
    <?php elseif ($erreurs !== []): ?>
      <p class="erreur" role="alert">Le message n'est pas parti : corrigez les champs indiqués.</p>
    <?php endif; ?>

    <form id="formulaire-contact" class="auth-formulaire" action="index.php?cible=contact" method="post" novalidate>
      <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">

      <!-- Champ piège anti-robot : caché aux humains, les robots le remplissent -->
      <div class="contact-piege" aria-hidden="true">
        <label for="site_web">Ne pas remplir ce champ</label>
        <input type="text" id="site_web" name="site_web" tabindex="-1" autocomplete="off">
      </div>

      <div class="contact-ligne">
        <div class="auth-champ">
          <label for="nom">Nom et prénom *</label>
          <input type="text" id="nom" name="nom" maxlength="100" autocomplete="name" required
                 value="<?= htmlspecialchars($champs["nom"]) ?>"<?= invalide($erreurs, "nom") ?>>
          <?php erreurContact($erreurs, "nom"); ?>
        </div>

        <div class="auth-champ">
          <label for="email">Adresse e-mail *</label>
          <input type="email" id="email" name="email" maxlength="100" autocomplete="email" required
                 placeholder="vous@exemple.fr"
                 value="<?= htmlspecialchars($champs["email"]) ?>"<?= invalide($erreurs, "email") ?>>
          <?php erreurContact($erreurs, "email"); ?>
        </div>
      </div>

      <div class="auth-champ">
        <label for="sujet">Sujet *</label>
        <select id="sujet" name="sujet" required<?= invalide($erreurs, "sujet") ?>>
          <option value="">Choisir un sujet</option>
<?php foreach ($sujets as $sujet): ?>
          <option<?= $champs["sujet"] === $sujet ? " selected" : "" ?>><?= htmlspecialchars($sujet) ?></option>
<?php endforeach; ?>
        </select>
        <?php erreurContact($erreurs, "sujet"); ?>
      </div>

      <div class="auth-champ">
        <label for="message">Message *</label>
        <textarea id="message" name="message" rows="7" maxlength="<?= $messageMax ?>" required
                  aria-describedby="compteur-message"<?= invalide($erreurs, "message") ?>><?= htmlspecialchars($champs["message"]) ?></textarea>
        <p class="contact-compteur" id="compteur-message"><?= mb_strlen($champs["message"]) ?> / <?= $messageMax ?> caractères</p>
        <?php erreurContact($erreurs, "message"); ?>
      </div>

      <div class="auth-case">
        <input type="checkbox" id="consentement" name="consentement" required<?= invalide($erreurs, "consentement") ?>>
        <label for="consentement">J'accepte que mes données soient utilisées pour traiter ma demande (voir les <a href="index.php?cible=mentions" target="_blank">mentions légales</a>). *</label>
      </div>
      <?php erreurContact($erreurs, "consentement"); ?>

      <button type="submit" class="auth-bouton">Envoyer mon message</button>
    </form>
<?php endif; ?>
  </section>

  <aside class="contact-infos">
    <section class="contact-encart">
      <h2>Avant d'écrire</h2>
      <p>La plupart des réponses sont déjà dans nos <a href="index.php?cible=faq">questions fréquentes</a>.</p>
      <p>Une question sur une création ? Le plus rapide est d'écrire directement à son artisan.</p>
    </section>
    <section class="contact-encart">
      <h2>Atelya</h2>
      <address>
        Projet étudiant ISEP<br>
        <a href="mailto:bonjour@atelya.fr">bonjour@atelya.fr</a>
      </address>
      <p class="auth-note">Réponse sous 48 h ouvrées, du lundi au vendredi.</p>
    </section>
  </aside>
</div>

<script src="js/contact.js" defer></script>
<?php require __DIR__ . "/pied.php"; ?>
