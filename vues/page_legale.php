<?php
/* Page publique CGU ou Mentions légales.
   Variables : $titre, $intro, $texte, $dateMaj (ou null), $version (ou null). */
require_once __DIR__ . "/texte_legal.php";
require __DIR__ . "/entete.php";

$sections = decouperTexteLegal($texte);
?>
<nav class="fil-ariane" aria-label="Fil d'Ariane">
  <ol>
    <li><a href="index.php">Accueil</a></li>
    <li aria-current="page"><?= htmlspecialchars($titre) ?></li>
  </ol>
</nav>

<article class="page-legale">
  <header class="page-legale-entete">
    <p class="page-legale-rubrique">Informations légales</p>
    <h1><?= htmlspecialchars($titre) ?></h1>
    <p><?= htmlspecialchars($intro) ?></p>
<?php if ($dateMaj !== null): ?>
    <p class="page-legale-note">
<?php if ($version !== null): ?>
      Version <?= htmlspecialchars($version) ?> ·
<?php endif; ?>
      Dernière mise à jour : <time datetime="<?= htmlspecialchars(substr($dateMaj, 0, 10)) ?>"><?= htmlspecialchars(dateEnFrancais($dateMaj)) ?></time>
    </p>
<?php endif; ?>
  </header>

<?php if ($sections === []): ?>
  <p>Ce texte n'est pas encore publié. Revenez bientôt.</p>
<?php else: ?>

  <!-- Sommaire : un lien par titre de section -->
  <nav class="page-legale-sommaire" aria-label="Sommaire">
    <ol>
<?php foreach ($sections as $section): ?>
<?php if ($section["titre"] !== ""): ?>
      <li><a href="#<?= $section["ancre"] ?>"><?= htmlspecialchars($section["titre"]) ?></a></li>
<?php endif; ?>
<?php endforeach; ?>
    </ol>
  </nav>

<?php foreach ($sections as $section): ?>
  <section<?= $section["ancre"] !== "" ? ' id="' . $section["ancre"] . '"' : "" ?>>
<?php if ($section["titre"] !== ""): ?>
    <h2><?= htmlspecialchars($section["titre"]) ?></h2>
<?php endif; ?>
<?php foreach ($section["blocs"] as $bloc): ?>
<?php if ($bloc["type"] === "liste"): ?>
    <ul>
<?php foreach ($bloc["elements"] as $element): ?>
      <li><?= htmlspecialchars($element) ?></li>
<?php endforeach; ?>
    </ul>
<?php else: ?>
    <p><?= htmlspecialchars($bloc["texte"]) ?></p>
<?php endif; ?>
<?php endforeach; ?>
  </section>
<?php endforeach; ?>

<?php endif; ?>
</article>
<?php require __DIR__ . "/pied.php"; ?>
