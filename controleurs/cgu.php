<?php
declare(strict_types=1);

require_once __DIR__ . "/../modeles/cgu.php";

// Contrôleur CGU (conditions générales d'utilisation)
//   index.php?cible=cgu                    -> page publique (dernière version)
//   index.php?cible=cgu&fonction=modifier  -> publier une nouvelle version (administrateurs seulement)

$fonction = $_GET["fonction"] ?? "voir";

switch ($fonction) {
    case "voir":
        $cgu = derniereCgu();
        $titre = "Conditions générales d'utilisation";
        $intro = "Ces conditions encadrent l'utilisation du site Atelya par les visiteurs, les clients et les artisans.";
        $texte = $cgu === false ? "" : $cgu["contenu"];
        $dateMaj = $cgu === false ? null : $cgu["date_publication"];
        $version = $cgu === false ? null : $cgu["version"];
        require __DIR__ . "/../vues/page_legale.php";
        break;

    case "modifier":
        if (($_SESSION["utilisateur"]["role"] ?? "") !== "admin") {
            http_response_code(403);
            $titre = "Accès refusé";
            $message = "Cette page est réservée aux administrateurs.";
            require __DIR__ . "/../vues/erreur.php";
            exit;
        }

        if (empty($_SESSION["csrf"])) {
            $_SESSION["csrf"] = bin2hex(random_bytes(32));
        }

        $derniere = derniereCgu();
        $erreur = "";

        // Valeurs du formulaire : par défaut, on repart de la dernière version publiée
        $version = $derniere === false ? "1.0" : $derniere["version"];
        $contenu = $derniere === false ? "" : $derniere["contenu"];

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $version = trim($_POST["version"] ?? "");
            $contenu = trim($_POST["contenu"] ?? "");
            $jetonRecu = $_POST["csrf"] ?? "";

            if (!hash_equals($_SESSION["csrf"], $jetonRecu)) {
                $erreur = "La page a expiré. Merci de réessayer.";
            } elseif ($version === "" || $contenu === "") {
                $erreur = "Le numéro de version et le texte sont obligatoires.";
            } elseif (mb_strlen($version) > 20) {
                $erreur = "Le numéro de version ne doit pas dépasser 20 caractères.";
            } elseif (versionCguExiste($version)) {
                // Chaque publication doit avoir son propre numéro, sinon l'historique est illisible
                $erreur = "La version « " . $version . " » existe déjà. Choisissez un nouveau numéro.";
            } else {
                ajouterVersionCgu($version, $contenu);
                header("Location: index.php?cible=cgu&fonction=modifier&ok=1");
                exit;
            }
        }

        $versions = listeVersionsCgu();
        $csrf = $_SESSION["csrf"];
        $titre = "Gérer les CGU";
        require __DIR__ . "/../vues/cgu_admin.php";
        break;

    default:
        http_response_code(404);
        $titre = "Page introuvable";
        $message = "Cette fonction n'existe pas.";
        require __DIR__ . "/../vues/erreur.php";
}
