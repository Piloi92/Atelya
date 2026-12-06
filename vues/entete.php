<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($titre ?? "Atelya") ?> – Atelya</title>
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Inter:wght@400;600&display=swap">
</head>
<body>

  <!-- Bandeau d'annonce -->
  <p class="annonce">Des objets qui ont une âme · Des rencontres qui laissent une trace</p>

  <!-- En-tête : logo, menu, outils -->
  <header class="entete">
    <a href="index.php" class="logo">
      <img src="img/logo-atelya.jpg" alt="Atelya" width="160">
      <span class="signature">Objets &amp; rencontres</span>
    </a>

    <nav class="menu">
      <ul>
        <li><a href="index.php"<?= ($_GET["cible"] ?? "accueil") === "accueil" ? ' aria-current="page"' : "" ?>>Accueil</a></li>
        <li><a href="#">La boutique</a></li>
        <li><a href="#">Les ateliers</a></li>
        <li><a href="#">Nos artisans</a></li>
        <li><a href="#">Le journal</a></li>
      </ul>
    </nav>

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
