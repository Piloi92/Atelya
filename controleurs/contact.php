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
// Ce sont des codes : c'est le code qui est rangé en base (il ne change pas avec la langue).
// Le texte affiché vient de lang/fr.php : t("contact_sujet_reservation"), t("contact_sujet_evenement")…
const CONTACT_SUJETS = ["reservation", "evenement", "compte", "artisan", "signalement", "autre"];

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
        $titre = "Messages reçus";   // page admin : reste en français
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
        $titre = t("erreur_introuvable_titre");
        $message = t("erreur_fonction");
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
            $erreurs["general"] = t("erreur_page_expiree");
        } elseif (($_POST["site_web"] ?? "") !== "") {
            // Champ piège invisible pour un humain : s'il est rempli, c'est un robot.
            // On fait comme si tout s'était bien passé, sans rien enregistrer.
            redirectionContact();
        } elseif (envoiTropRapide()) {
            $erreurs["general"] = t("contact_err_rafale");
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
    $titre = t("contact_titre");
    require __DIR__ . "/../vues/contact.php";
}

// Renvoie un tableau d'erreurs : clé = nom du champ, valeur = message. Tableau vide = tout est bon.
function verifierMessageContact(array $champs): array
{
    $erreurs = [];

    if (mb_strlen($champs["nom"]) < 2) {
        $erreurs["nom"] = t("contact_err_nom");
    } elseif (mb_strlen($champs["nom"]) > CONTACT_NOM_MAX) {
        $erreurs["nom"] = str_replace("{max}", (string) CONTACT_NOM_MAX, t("contact_err_nom_long"));
    }

    if (filter_var($champs["email"], FILTER_VALIDATE_EMAIL) === false) {
        $erreurs["email"] = t("contact_err_email");
    } elseif (mb_strlen($champs["email"]) > CONTACT_EMAIL_MAX) {
        $erreurs["email"] = t("contact_err_email_long");
    }

    if (!in_array($champs["sujet"], CONTACT_SUJETS, true)) {
        $erreurs["sujet"] = t("contact_err_sujet");
    }

    $longueur = mb_strlen($champs["message"]);
    if ($longueur < CONTACT_MESSAGE_MIN) {
        $erreurs["message"] = str_replace("{min}", (string) CONTACT_MESSAGE_MIN, t("contact_err_message_court"));
    } elseif ($longueur > CONTACT_MESSAGE_MAX) {
        $erreurs["message"] = str_replace("{max}", (string) CONTACT_MESSAGE_MAX, t("contact_err_message_long"));
    }

    if (!isset($_POST["consentement"])) {
        $erreurs["consentement"] = t("contact_err_consentement");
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
    // E-mail destiné à l'équipe : toujours en français.
    // $francais = textes de lang/fr.php, chargés par langue.php (même si le visiteur est en anglais).
    global $francais;
    $libelleSujet = $francais["contact_sujet_" . $champs["sujet"]];
    $sujetMail = "Atelya - Contact : " . $libelleSujet;

    $corps = "Nouveau message reçu depuis le formulaire de contact.\n\n"
        . "Nom : " . $champs["nom"] . "\n"
        . "E-mail : " . $champs["email"] . "\n"
        . "Sujet : " . $libelleSujet . "\n\n"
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
        $titre = t("erreur_acces_titre");
        $message = t("erreur_acces_admin");
        global $langue;
        require __DIR__ . "/../vues/erreur.php";
        exit;
    }
}
