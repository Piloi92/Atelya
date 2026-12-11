<?php /* Variables : $titre, $messages, $nbATraiter, $csrf. */

// Le sujet est rangé en base sous forme de code ("compte", "autre"…).
// On affiche son texte traduit ; si le code est inconnu (ancien message), on l'affiche tel quel.
function libelleSujet(string $sujet): string
{
    $cle = "contact_sujet_" . $sujet;
    $texte = t($cle);
    return $texte === $cle ? $sujet : $texte;   // t() renvoie la clé elle-même si elle n'existe pas
}
?>
<?php require __DIR__ . "/entete.php"; ?>
<?php $actif = "contact"; require __DIR__ . "/admin_menu.php"; ?>
<h1><?= htmlspecialchars($titre) ?></h1>

<p><?= $nbATraiter ?> message<?= $nbATraiter > 1 ? "s" : "" ?> à traiter sur <?= count($messages) ?> au total.</p>

<?php if ($messages === []): ?>
  <p>Aucun message pour le moment.</p>
<?php else: ?>
  <?php foreach ($messages as $m): ?>
    <article class="contact-message<?= $m["traite"] ? " contact-traite" : "" ?>">
      <header>
        <h2><?= htmlspecialchars(libelleSujet($m["sujet"])) ?></h2>
        <p>
          De <strong><?= htmlspecialchars($m["nom"]) ?></strong>
          (<a href="mailto:<?= htmlspecialchars($m["email"]) ?>"><?= htmlspecialchars($m["email"]) ?></a>)
          · le <?= htmlspecialchars(date("d/m/Y à H:i", strtotime($m["date_envoi"]))) ?>
          · <span class="contact-etat"><?= $m["traite"] ? "Traité" : "À traiter" ?></span>
        </p>
      </header>

      <p><?= nl2br(htmlspecialchars($m["contenu"])) ?></p>

      <div class="contact-actions">
        <a href="mailto:<?= htmlspecialchars($m["email"]) ?>?subject=<?= rawurlencode("Re : " . libelleSujet($m["sujet"])) ?>">Répondre par e-mail</a>

        <form method="post" action="index.php?cible=contact&amp;fonction=traiter">
          <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
          <input type="hidden" name="id" value="<?= (int) $m["id_contact"] ?>">
          <!-- On envoie l'état inverse de l'état actuel -->
          <input type="hidden" name="traite" value="<?= $m["traite"] ? "0" : "1" ?>">
          <button type="submit"><?= $m["traite"] ? "Remettre à traiter" : "Marquer comme traité" ?></button>
        </form>

        <form method="post" action="index.php?cible=contact&amp;fonction=supprimer"
              onsubmit="return confirm('Supprimer ce message ?');">
          <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
          <input type="hidden" name="id" value="<?= (int) $m["id_contact"] ?>">
          <button type="submit">Supprimer</button>
        </form>
      </div>
    </article>
  <?php endforeach; ?>
<?php endif; ?>
<?php require __DIR__ . "/pied.php"; ?>
