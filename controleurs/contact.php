<?php
declare(strict_types=1);

require_once __DIR__ . "/../modeles/contact.php";

// Contrôleur Contact
//   index.php?cible=contact                       -> formulaire (tout le monde)
//   index.php?cible=contact&fonction=messages     -> liste des messages reçus (admin)
//   index.php?cible=contact&fonction=traiter      -> POST : changer l'état d'un message (admin)
//   index.php?cible=contact&fonction=supprimer    -> POST : supprimer un message (admin)

// Adresse de l'équipe qui reçoit une copie de chaque message.
const CONTACT_EMAIL_EQUIPE = "bonjour@atelya.fr";
const CONTACT_EXPEDITEUR = "no-reply@atelya.fr";

// Longueurs autorisées (le nom et l'e-mail suivent la taille des colonnes en base).
const CONTACT_NOM_MAX = 100;
const CONTACT_EMAIL_MAX = 100;
const CONTACT_MESSAGE_MIN = 10;
const CONTACT_MESSAGE_MAX = 2000;

// Anti-envoi en rafale : un message toutes les 60 secondes au plus par visiteur.
const CONTACT_DELAI_SECONDES = 60;

// Sujets proposés dans la liste déroulante. On n'accepte que ceux-là.
const CONTACT_SUJETS = [
    "Réservation d'une création",
    "Événement ou atelier",
    "Mon compte",
    "Devenir artisan partenaire",
    "Signaler un contenu",
    "Autre demande",
];

// Jeton anti-CSRF partagé avec les autres formulaires du site
if (empty($_SESSION["csrf"])) {
    $_SESSION["csrf"] = bin2hex(random_bytes(32));
}

$fonction = $_GET["fonction"] ?? "formulaire";

switch ($fonction) {
    case "formulaire":
        pageContact();
        break;

    case "messages":
        verifierAdmin();
        $messages = listeMessagesContact();
        $nbATraiter = nombreMessagesATraiter();
        $csrf = $_SESSION["csrf"];
        $titre = "Messages reçus";
        require __DIR__ . "/../vues/contact_admin.php";
        break;

    case "traiter":
        verifierAdmin();
        if ($_SERVER["REQUEST_METHOD"] === "POST" && jetonValide()) {
            $traite = ($_POST["traite"] ?? "") === "1";
            changerEtatMessageContact((int) ($_POST["id"] ?? 0), $traite);
        }
        header("Location: index.php?cible=contact&fonction=messages");
        exit;

    case "supprimer":
        verifierAdmin();
        if ($_SERVER["REQUEST_METHOD"] === "POST" && jetonValide()) {
            supprimerMessageContact((int) ($_POST["id"] ?? 0));
        }
        header("Location: index.php?cible=contact&fonction=messages");
        exit;

    default:
        http_response_code(404);
        $titre = "Page introuvable";
        $message = "Cette fonction n'existe pas.";
        require __DIR__ . "/../vues/erreur.php";
}


// ==================== Page publique ====================

function pageContact(): void
{
    global $langue;   // utilisée par entete.php

    $erreurs = [];
    $envoye = isset($_GET["envoye"]);

    // Valeurs par défaut : si l'utilisateur est connecté, on pré-remplit son nom
    $champs = [
        "nom"     => isset($_SESSION["utilisateur"])
                     ? $_SESSION["utilisateur"]["prenom"] . " " . $_SESSION["utilisateur"]["nom"]
                     : "",
        "email"   => "",
        "sujet"   => "",
        "message" => "",
    ];

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $champs = [
            "nom"     => trim($_POST["nom"] ?? ""),
            "email"   => trim($_POST["email"] ?? ""),
            "sujet"   => $_POST["sujet"] ?? "",
            "message" => trim($_POST["message"] ?? ""),
        ];

        if (!jetonValide()) {
            $erreurs["general"] = "La page a expiré. Merci de réessayer.";
        } elseif (($_POST["site_web"] ?? "") !== "") {
            // Champ piège invisible pour un humain : s'il est rempli, c'est un robot.
            // On fait comme si tout s'était bien passé, sans rien enregistrer.
            redirectionContact();
        } elseif (envoiTropRapide()) {
            $erreurs["general"] = "Vous venez déjà d'envoyer un message. Patientez une minute avant d'en envoyer un autre.";
        } else {
            $erreurs = verifierMessageContact($champs);
        }

        if ($erreurs === []) {
            enregistrerMessageContact($champs["nom"], $champs["email"], $champs["sujet"], $champs["message"]);
            envoyerMailEquipe($champs);
            $_SESSION["dernier_contact"] = time();
            // Redirection après envoi : un rafraîchissement de la page ne renvoie pas le message.
            redirectionContact();
        }
    }

    $sujets = CONTACT_SUJETS;
    $messageMax = CONTACT_MESSAGE_MAX;
    $csrf = $_SESSION["csrf"];
    $titre = "Nous contacter";
    require __DIR__ . "/../vues/contact.php";
}

// Renvoie un tableau d'erreurs : clé = nom du champ, valeur = message. Tableau vide = tout est bon.
function verifierMessageContact(array $champs): array
{
    $erreurs = [];

    if (mb_strlen($champs["nom"]) < 2) {
        $erreurs["nom"] = "Indiquez votre nom.";
    } elseif (mb_strlen($champs["nom"]) > CONTACT_NOM_MAX) {
        $erreurs["nom"] = "Le nom ne doit pas dépasser " . CONTACT_NOM_MAX . " caractères.";
    }

    if (filter_var($champs["email"], FILTER_VALIDATE_EMAIL) === false) {
        $erreurs["email"] = "Indiquez une adresse e-mail valide, par exemple vous@exemple.fr.";
    } elseif (mb_strlen($champs["email"]) > CONTACT_EMAIL_MAX) {
        $erreurs["email"] = "L'adresse e-mail est trop longue.";
    }

    if (!in_array($champs["sujet"], CONTACT_SUJETS, true)) {
        $erreurs["sujet"] = "Choisissez un sujet dans la liste.";
    }

    $longueur = mb_strlen($champs["message"]);
    if ($longueur < CONTACT_MESSAGE_MIN) {
        $erreurs["message"] = "Votre message doit faire au moins " . CONTACT_MESSAGE_MIN . " caractères.";
    } elseif ($longueur > CONTACT_MESSAGE_MAX) {
        $erreurs["message"] = "Votre message ne doit pas dépasser " . CONTACT_MESSAGE_MAX . " caractères.";
    }

    if (!isset($_POST["consentement"])) {
        $erreurs["consentement"] = "Vous devez accepter l'utilisation de vos données pour traiter la demande.";
    }

    return $erreurs;
}

// Vrai si le dernier message de ce visiteur date de moins de 60 secondes.
function envoiTropRapide(): bool
{
    $dernier = $_SESSION["dernier_contact"] ?? 0;
    return time() - $dernier < CONTACT_DELAI_SECONDES;
}

function redirectionContact(): never
{
    header("Location: index.php?cible=contact&envoye=1");
    exit;
}


// ==================== E-mail à l'équipe ====================

// Prévient l'équipe qu'un message est arrivé. Le message est déjà en base :
// si l'e-mail ne part pas (cas de XAMPP sans serveur mail), on ne perd rien.
function envoyerMailEquipe(array $champs): void
{
    $sujetMail = "Atelya - Contact : " . $champs["sujet"];

    $corps = "Nouveau message reçu depuis le formulaire de contact.\n\n"
        . "Nom : " . $champs["nom"] . "\n"
        . "E-mail : " . $champs["email"] . "\n"
        . "Sujet : " . $champs["sujet"] . "\n\n"
        . $champs["message"] . "\n\n"
        . "Tous les messages : index.php?cible=contact&fonction=messages";

    // Reply-To : en cliquant sur « Répondre », l'équipe écrit directement au visiteur.
    // L'adresse a été vérifiée par filter_var(), elle ne peut pas contenir de retour à la ligne.
    $entetes = "From: Atelya <" . CONTACT_EXPEDITEUR . ">\r\n"
        . "Reply-To: " . $champs["email"] . "\r\n"
        . "Content-Type: text/plain; charset=UTF-8";

    $envoye = @mail(CONTACT_EMAIL_EQUIPE, mb_encode_mimeheader($sujetMail, "UTF-8"), $corps, $entetes);
    if (!$envoye) {
        error_log("Atelya : e-mail de contact non envoyé (le message est bien enregistré en base).");
    }
}


// ==================== Sécurité ====================

function jetonValide(): bool
{
    return isset($_POST["csrf"]) && hash_equals($_SESSION["csrf"], $_POST["csrf"]);
}

function verifierAdmin(): void
{
    if (($_SESSION["utilisateur"]["role"] ?? "") !== "admin") {
        http_response_code(403);
        $titre = "Accès refusé";
        $message = "Cette page est réservée aux administrateurs.";
        global $langue;
        require __DIR__ . "/../vues/erreur.php";
        exit;
    }
}
