<?php
declare(strict_types=1);

require_once __DIR__ . "/../modeles/faq_admin.php";

// Contrôleur back office FAQ : appelle le modèle, choisit la vue. Ni SQL ni HTML ici.

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Réservé aux administrateurs : le rôle est rangé dans la session à la connexion
// (voir ouvrirSession() dans controleurs/utilisateurs.php).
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
$csrf = $_SESSION["csrf"];

function csrfValide(): bool
{
    return hash_equals($_SESSION["csrf"] ?? "", $_POST["csrf"] ?? "");
}

$messagesSucces = [
    "ajoute"    => "La question a été ajoutée.",
    "modifie"   => "La question a été modifiée.",
    "supprime"  => "La question a été supprimée.",
];

$fonction = $_GET["fonction"] ?? "liste";

switch ($fonction) {
    case "liste":
        $questions = listeFaqAdmin();
        $succes = $messagesSucces[$_GET["succes"] ?? ""] ?? "";
        $titre = "Gestion de la FAQ";
        require __DIR__ . "/../vues/admin_faq_liste.php";
        break;

    case "ajouter":
    case "modifier":
        $modification = ($fonction === "modifier");
        $id = (int) ($_GET["id"] ?? 0);
        $faq = ["question" => "", "reponse" => "", "ordre_affichage" => prochainOrdreFaq()];
        $erreur = "";

        if ($modification) {
            $existante = trouverFaq($id);
            if ($existante === null) {
                http_response_code(404);
                $titre = "Page introuvable";
                $message = "Cette question n'existe pas.";
                require __DIR__ . "/../vues/erreur.php";
                break;
            }
            $faq = $existante;
        }

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $faq["question"] = trim($_POST["question"] ?? "");
            $faq["reponse"] = trim($_POST["reponse"] ?? "");
            $faq["ordre_affichage"] = (int) ($_POST["ordre_affichage"] ?? 0);

            if (!csrfValide()) {
                $erreur = "Session expirée, veuillez réessayer.";
            } elseif ($faq["question"] === "" || $faq["reponse"] === "") {
                $erreur = "La question et la réponse sont obligatoires.";
            } elseif (mb_strlen($faq["question"]) > 255) {
                $erreur = "La question ne doit pas dépasser 255 caractères.";
            } elseif ($faq["ordre_affichage"] < 1) {
                $erreur = "L'ordre d'affichage doit être un nombre positif.";
            } else {
                if ($modification) {
                    modifierFaq($id, $faq["question"], $faq["reponse"], $faq["ordre_affichage"]);
                    header("Location: index.php?cible=admin_faq&fonction=liste&succes=modifie");
                } else {
                    ajouterFaq($faq["question"], $faq["reponse"], $faq["ordre_affichage"]);
                    header("Location: index.php?cible=admin_faq&fonction=liste&succes=ajoute");
                }
                exit;
            }
        }

        $titre = $modification ? "Modifier la question" : "Ajouter une question";
        require __DIR__ . "/../vues/admin_faq_form.php";
        break;

    case "supprimer":
        // Suppression uniquement en POST + jeton CSRF
        if ($_SERVER["REQUEST_METHOD"] === "POST" && csrfValide()) {
            supprimerFaq((int) ($_POST["id"] ?? 0));
            header("Location: index.php?cible=admin_faq&fonction=liste&succes=supprime");
            exit;
        }
        http_response_code(400);
        $titre = "Requête invalide";
        $message = "La suppression a échoué.";
        require __DIR__ . "/../vues/erreur.php";
        break;

    default:
        http_response_code(404);
        $titre = "Page introuvable";
        $message = "Cette fonction n'existe pas.";
        require __DIR__ . "/../vues/erreur.php";
}
