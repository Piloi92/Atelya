<?php /* Petit menu commun aux pages d'administration. $actif = "faq", "cgu", "mentions" ou "contact". */ ?>
<nav class="admin-menu" aria-label="Administration">
  <a href="index.php?cible=admin_faq"<?= $actif === "faq" ? ' aria-current="page"' : "" ?>>FAQ</a>
  <a href="index.php?cible=cgu&amp;fonction=modifier"<?= $actif === "cgu" ? ' aria-current="page"' : "" ?>>CGU</a>
  <a href="index.php?cible=mentions&amp;fonction=modifier"<?= $actif === "mentions" ? ' aria-current="page"' : "" ?>>Mentions légales</a>
  <a href="index.php?cible=contact&amp;fonction=messages"<?= $actif === "contact" ? ' aria-current="page"' : "" ?>>Messages de contact</a>
</nav>
