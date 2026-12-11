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
      <a href="index.php?cible=utilisateurs&amp;fonction=connexion" aria-label="<?= htmlspecialchars(t("entete_compte_aria")) ?>"><img src="https://placehold.co/24x24" alt=""></a>
      <a href="#" aria-label="Mes réservations (3)">
        <img src="https://placehold.co/24x24" alt="">
        <span class="compteur">3</span>
      </a>
    </div>
  </header>

  <!-- Connexion : affiche qui est connecté, sinon les liens Connexion / Créer un compte -->
  <p class="compte">
<?php if (isset($_SESSION["utilisateur"])): ?>
    <?= htmlspecialchars(str_replace("{prenom}", $_SESSION["utilisateur"]["prenom"], t("entete_compte_bonjour"))) ?> ·
<?php if (in_array($_SESSION["utilisateur"]["role"], ["artisan", "admin"], true)): ?>
    <a href="index.php?cible=mes_ateliers"><?= htmlspecialchars(t("entete_compte_mes_ateliers")) ?></a> ·
<?php endif; ?>
<?php if ($_SESSION["utilisateur"]["role"] === "admin"): ?>
    <a href="index.php?cible=admin_faq"><?= htmlspecialchars(t("entete_compte_admin")) ?></a> ·
<?php endif; ?>
    <a href="index.php?cible=utilisateurs&amp;fonction=deconnexion&amp;csrf=<?= htmlspecialchars($_SESSION["csrf"] ?? "") ?>"><?= htmlspecialchars(t("entete_compte_deconnexion")) ?></a>
<?php else: ?>
    <a href="index.php?cible=utilisateurs&amp;fonction=connexion"><?= htmlspecialchars(t("entete_compte_connexion")) ?></a> /
    <a href="index.php?cible=utilisateurs&amp;fonction=inscription"><?= htmlspecialchars(t("entete_compte_creer")) ?></a>
<?php endif; ?>
  </p>

  <main>
<?php if (isset($_SESSION["message"])): ?>
    <!-- Message affiché une seule fois (après connexion, inscription, déconnexion…) -->
    <p class="succes" role="status"><?= htmlspecialchars($_SESSION["message"]) ?></p>
    <?php unset($_SESSION["message"]); ?>
<?php endif; ?>
