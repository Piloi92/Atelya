<?php
declare(strict_types=1);

// Contrôleur de l'accueil : récupère les derniers produits, puis affiche la vue
$titre = "Accueil";
require_once __DIR__ . "/../modeles/accueil.php";
$produits = derniersProduits();
require __DIR__ . "/../vues/accueil.php";
