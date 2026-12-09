<?php
declare(strict_types=1);

require_once __DIR__ . "/../modeles/mentions.php";

// Contrôleur Mentions légales
//   index.php?cible=mentions                    -> page publique (tout le monde)
//   index.php?cible=mentions&fonction=modifier  -> formulaire (administrateurs seulement)

$fonction = $_GET["fonction"] ?? "voir";

switch ($fonction) {
    case "voir":
        $mentions = lireMentions();
        $titre = "Mentions légales";
        $intro = "Informations prévues par la loi n° 2004-575 du 21 juin 2004 pour la confiance dans l'économie numérique.";
        $texte = $mentions === false ? "" : $mentions["contenu"];
        $dateMaj = $mentions === false ? null : $mentions["date_modification"];
        $version = null;
        require __DIR__ . "/../vues/page_legale.php";
        break;

    case "modifier":
        // Réservé aux administrateurs : le rôle est rangé dans la session à la connexion
        // (voir ouvrirSession() dans controleurs/utilisateurs.php).
        if (($_SESSION["utilisateur"]["role"] ?? "") !== "admin") {
            http_response_code(403);
            $titre = "Accès refusé";
            $message = "Cette page est réservée aux administrateurs.";
            require __DIR__ . "/../vues/erreur.php";
            exit;
        }

        // Jeton anti-CSRF partagé avec les autres pages d'administration
        if (empty($_SESSION["csrf"])) {
            $_SESSION["csrf"] = bin2hex(random_bytes(32));
        }

        $mentions = lireMentions();
        $erreur = "";

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $contenu = trim($_POST["contenu"] ?? "");
            $jetonRecu = $_POST["csrf"] ?? "";

            if (!hash_equals($_SESSION["csrf"], $jetonRecu)) {
                $erreur = "La page a expiré. Merci de réessayer.";
            } elseif ($contenu === "") {
                $erreur = "Le texte ne peut pas être vide.";
            } else {
                if ($mentions === false) {
                    creerMentions($contenu);
                } else {
                    modifierMentions((int) $mentions["id_mention"], $contenu);
                }
                header("Location: index.php?cible=mentions&fonction=modifier&ok=1");
                exit;
            }
        }

        // Texte à remettre dans le formulaire : celui tapé (si erreur) ou celui en base
        $contenu = $_POST["contenu"] ?? ($mentions === false ? "" : $mentions["contenu"]);
        $csrf = $_SESSION["csrf"];
        $titre = "Modifier les mentions légales";
        require __DIR__ . "/../vues/mentions_admin.php";
        break;

    default:
        http_response_code(404);
        $titre = "Page introuvable";
        $message = "Cette fonction n'existe pas.";
        require __DIR__ . "/../vues/erreur.php";
}
