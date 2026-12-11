<?php
/* Page publique CGU ou Mentions légales.
   Variables : $titre, $intro, $texte, $dateMaj (ou null), $version (ou null). */
require_once __DIR__ . "/texte_legal.php";
require __DIR__ . "/entete.php";

$sections = decouperTexteLegal($texte);
?>
<nav class="fil-ariane" aria-label="<?= htmlspecialchars(t("legal_fil_aria")) ?>">
  <ol>
    <li><a href="index.php"><?= htmlspecialchars(t("legal_fil_accueil")) ?></a></li>
    <li aria-current="page"><?= htmlspecialchars($titre) ?></li>
  </ol>
</nav>

<article class="page-legale">
  <header class="page-legale-entete">
    <p class="page-legale-rubrique"><?= htmlspecialchars(t("legal_rubrique")) ?></p>
    <h1><?= htmlspecialchars($titre) ?></h1>
    <p><?= htmlspecialchars($intro) ?></p>
<?php if ($dateMaj !== null): ?>
    <p class="page-legale-note">
<?php if ($version !== null): ?>
      <?= htmlspecialchars(str_replace("{version}", $version, t("legal_version"))) ?> ·
<?php endif; ?>
      <?= htmlspecialchars(t("legal_mise_a_jour")) ?> <time datetime="<?= htmlspecialchars(substr($dateMaj, 0, 10)) ?>"><?= htmlspecialchars(dateLisible($dateMaj)) ?></time>
    </p>
<?php endif; ?>
<?php if (t("legal_note_langue") !== ""): ?>
    <!-- Vide en français : s'affiche seulement si la langue choisie a une phrase pour ça -->
    <p class="page-legale-note"><?= htmlspecialchars(t("legal_note_langue")) ?></p>
<?php endif; ?>
  </header>

<?php if ($sections === []): ?>
  <p><?= htmlspecialchars(t("legal_pas_publie")) ?></p>
<?php else: ?>

  <!-- Sommaire : un lien par titre de section -->
  <nav class="page-legale-sommaire" aria-label="<?= htmlspecialchars(t("legal_sommaire")) ?>">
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
