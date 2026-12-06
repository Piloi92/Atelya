<?php
declare(strict_types=1);

require_once __DIR__ . "/../modeles/faq.php";

// Contrôleur FAQ : appelle le modèle, choisit la vue. Ni SQL ni HTML ici.

$fonction = $_GET["fonction"] ?? "liste";

switch ($fonction) {
    case "liste":
        $questions = listeFaq();
        $titre = "Questions fréquentes";
        require __DIR__ . "/../vues/faq.php";
        break;

    default:
        http_response_code(404);
        $titre = "Page introuvable";
        $message = "Cette fonction n'existe pas.";
        require __DIR__ . "/../vues/erreur.php";
}
