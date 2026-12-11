<?php
declare(strict_types=1);
session_start();
require __DIR__ . "/langue.php";
// ---------- Routeur : seul point d'entrée du site ----------
// index.php                    -> accueil
// index.php?cible=faq          -> FAQ
// Chaque membre ajoute sa cible ici + son contrôleur dans controleurs/

$cible = $_GET["cible"] ?? "accueil";

// Liste blanche : jamais de require direct d'un paramètre non vérifié
$autorises = ["accueil", "faq", "mentions", "cgu", "contact", "carte", "admin_faq", "utilisateurs", "mes_ateliers"];
$fichier = __DIR__ . "/controleurs/" . $cible . ".php";

if (!in_array($cible, $autorises, true) || !file_exists($fichier)) {
    http_response_code(404);
    $titre = "Page introuvable";
    $message = "La page demandée n'existe pas.";
    require __DIR__ . "/vues/erreur.php";
    exit;
}

try {
    require $fichier;
} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    $titre = "Erreur";
    $message = "Une erreur est survenue, réessayez plus tard.";
    require __DIR__ . "/vues/erreur.php";
}
