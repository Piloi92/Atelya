<!DOCTYPE html>
<html lang="<?= htmlspecialchars($langue) ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($titre ?? "Atelya") ?> – Atelya</title>
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Inter:wght@400;600&display=swap">
</head>

<body>
  <!-- Bandeau d'annonce -->
  <p class="annonce"><?= htmlspecialchars(t("annonce")) ?></p>

  <!-- En-tête : logo, menu, outils -->
  <header class="entete">
    <a href="index.php" class="logo">
      <img src="img/logo-atelya.jpg" alt="Atelya" width="160">
      <span class="signature"><?= htmlspecialchars(t("signature")) ?></span>
    </a>

    <nav class="menu">
      <ul>
        <li><a href="index.php"<?= ($_GET["cible"] ?? "accueil") === "accueil" ? ' aria-current="page"' : "" ?>><?= htmlspecialchars(t("menu_accueil")) ?></a></li>
        <li><a href="#"><?= htmlspecialchars(t("menu_boutique")) ?></a></li>
        <li><a href="#"><?= htmlspecialchars(t("menu_ateliers")) ?></a></li>
        <li><a href="index.php?cible=carte"><?= htmlspecialchars(t("menu_artisans")) ?></a></li>
        <li><a href="#"><?= htmlspecialchars(t("menu_journal")) ?></a></li>
      </ul>
    </nav>

    <!-- Choix de la langue : garde la page en cours et ajoute ?lang=... -->
    <p class="langues">
      <a href="?<?= htmlspecialchars(http_build_query(array_merge($_GET, ["lang" => "fr"]))) ?>" lang="fr"<?= $langue === "fr" ? ' aria-current="true"' : "" ?>>FR</a> |
      <a href="?<?= htmlspecialchars(http_build_query(array_merge($_GET, ["lang" => "en"]))) ?>" lang="en"<?= $langue === "en" ? ' aria-current="true"' : "" ?>>EN</a>
    </p>

    <div class="outils">
      <a href="#" aria-label="Rechercher"><img src="https://placehold.co/24x24" alt=""></a>
      <a href="#" aria-label="Mon compte"><img src="https://placehold.co/24x24" alt=""></a>
      <a href="#" aria-label="Mes réservations (3)">
        <img src="https://placehold.co/24x24" alt="">
        <span class="compteur">3</span>
      </a>
    </div>
  </header>

  <main>