<?php
declare(strict_types=1);

require_once __DIR__ . "/../modeles/utilisateurs.php";

// Contrôleur utilisateurs : connexion, inscription, déconnexion, mot de passe oublié.
// Lit l'URL et les formulaires, appelle le modèle, choisit la vue. Ni SQL ni HTML ici.
//
// index.php?cible=utilisateurs&fonction=connexion
// index.php?cible=utilisateurs&fonction=inscription&role=client   (ou role=artisan)
// index.php?cible=utilisateurs&fonction=deconnexion
// index.php?cible=utilisateurs&fonction=mot_de_passe_oublie
// index.php?cible=utilisateurs&fonction=reinitialiser&jeton=...

// Adresse du site, utilisée dans le lien de l'e-mail. À changer sur le vrai serveur.
const URL_SITE = "http://localhost/Atelya";
// Adresse qui apparaît comme expéditeur des e-mails.
const MAIL_EXPEDITEUR = "no-reply@atelya.fr";

// Après 5 mots de passe faux, on bloque les essais pendant 60 secondes.
const ESSAIS_MAX = 5;
const ATTENTE_SECONDES = 60;

// Longueur minimale d'un mot de passe.
const MDP_LONGUEUR_MIN = 12;

// Pays proposés à l'inscription artisan.
const PAYS_AUTORISES = ["France", "Belgique", "Suisse"];


$fonction = $_GET["fonction"] ?? "connexion";

switch ($fonction) {
    case "connexion":
        pageConnexion();
        break;

    case "inscription":
        pageInscription();
        break;

    case "deconnexion":
        deconnexion();
        break;

    case "mot_de_passe_oublie":
        pageMotDePasseOublie();
        break;

    case "reinitialiser":
        pageReinitialiser();
        break;

    default:
        http_response_code(404);
        $titre = "Page introuvable";
        $message = "Cette fonction n'existe pas.";
        require __DIR__ . "/../vues/erreur.php";
}


// ==================== Les pages ====================

// ---------- Connexion ----------
function pageConnexion(): void
{
    global $langue; // créée par langue.php, utilisée par vues/entete.php

    if (estConnecte()) {
        redirection(pageDuRole($_SESSION["utilisateur"]["role"]));
    }

    $erreur = "";
    $email = "";

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $email = trim($_POST["email"] ?? "");
        $motDePasse = $_POST["mot_de_passe"] ?? "";

        if (!formulaireAuthentique()) {
            $erreur = "La page a expiré. Merci de réessayer.";
        } elseif (tropDEssais()) {
            $erreur = "Trop d'essais. Patientez une minute avant de recommencer.";
        } else {
            $utilisateur = utilisateurParEmail($email);

            // password_verify compare le mot de passe tapé avec la version hachée en base.
            if ($utilisateur !== false && password_verify($motDePasse, $utilisateur["mot_de_passe"])) {
                ouvrirSession($utilisateur);
                $_SESSION["message"] = "Bonjour " . $utilisateur["prenom"] . ", vous êtes connecté(e) "
                    . "(compte " . nomDuRole($utilisateur["role"]) . ").";
                // Chaque rôle arrive sur sa page : l'admin sur le back office, les autres sur l'accueil.
                redirection(pageDuRole($utilisateur["role"]));
            }

            // Même message que l'e-mail ou le mot de passe soit faux :
            // on ne révèle pas quels e-mails ont un compte.
            noterEchec();
            $erreur = "E-mail ou mot de passe incorrect.";
        }
    }

    $titre = "Connexion";
    $csrf = jetonCsrf();
    require __DIR__ . "/../vues/connexion.php";
}


// ---------- Inscription ----------
function pageInscription(): void
{
    global $langue; // créée par langue.php, utilisée par vues/entete.php

    if (estConnecte()) {
        redirection("index.php");
    }

    // Le rôle vient de l'URL (onglets) ou du champ caché du formulaire.
    // Tout ce qui n'est pas "artisan" devient "client" : pas d'inscription "admin" possible.
    $role = ($_POST["role"] ?? $_GET["role"] ?? "client") === "artisan" ? "artisan" : "client";

    $valeurs = lireFormulaireInscription();
    $erreurs = [];

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        if (!formulaireAuthentique()) {
            $erreurs["general"] = "La page a expiré. Merci de réessayer.";
        } else {
            $erreurs = verifierInscription($valeurs, $role);
        }

        if ($erreurs === []) {
            $donnees = preparerDonneesInscription($valeurs, $role);
            $id = creerUtilisateur($donnees);

            ouvrirSession([
                "id_utilisateur" => $id,
                "prenom" => $valeurs["prenom"],
                "nom" => $valeurs["nom"],
                "role" => $role,
            ]);
            $_SESSION["message"] = "Bienvenue " . $valeurs["prenom"] . " ! Votre compte est créé.";
            redirection("index.php");
        }
    }

    $titre = $role === "artisan" ? "Créer un compte artisan" : "Créer un compte client";
    $csrf = jetonCsrf();
    $paysAutorises = PAYS_AUTORISES;
    $longueurMin = MDP_LONGUEUR_MIN;
    require __DIR__ . "/../vues/inscription.php";
}


// ---------- Déconnexion ----------
function deconnexion(): void
{
    // Le lien de déconnexion contient le jeton csrf : un autre site ne peut pas nous déconnecter.
    if (isset($_SESSION["csrf"], $_GET["csrf"]) && hash_equals($_SESSION["csrf"], $_GET["csrf"])) {
        $_SESSION = [];
        session_destroy();
        session_start();
        $_SESSION["message"] = "Vous êtes déconnecté(e). À bientôt !";
    }
    redirection("index.php");
}


// ---------- Mot de passe oublié : demande du lien ----------
function pageMotDePasseOublie(): void
{
    global $langue; // créée par langue.php, utilisée par vues/entete.php

    $erreur = "";
    $envoye = false;
    $lienDemo = "";
    $email = "";

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $email = trim($_POST["email"] ?? "");

        if (!formulaireAuthentique()) {
            $erreur = "La page a expiré. Merci de réessayer.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreur = "Saisissez une adresse e-mail valide.";
        } else {
            $utilisateur = utilisateurParEmail($email);

            if ($utilisateur !== false) {
                // Jeton : 64 caractères au hasard, impossible à deviner.
                $jetonLien = bin2hex(random_bytes(32));

                // En base, on garde seulement son empreinte (sha256).
                // Si quelqu'un lit la base, il ne peut pas reconstruire le lien.
                creerDemandeReinitialisation((int) $utilisateur["id_utilisateur"], hash("sha256", $jetonLien));

                $lien = URL_SITE . "/index.php?cible=utilisateurs&fonction=reinitialiser&jeton=" . $jetonLien;
                $mailParti = envoyerMailReinitialisation($utilisateur["email"], $utilisateur["prenom"], $lien);

                // Sur l'ordinateur de développement, si l'envoi échoue (XAMPP sans serveur mail),
                // on affiche le lien pour pouvoir tester. Jamais sur le vrai serveur.
                if (!$mailParti && estEnLocal()) {
                    $lienDemo = $lien;
                }
            }

            // Même message dans tous les cas : on ne révèle pas si le compte existe.
            $envoye = true;
        }
    }

    $titre = "Mot de passe oublié";
    $csrf = jetonCsrf();
    require __DIR__ . "/../vues/mot_de_passe_oublie.php";
}


// ---------- Mot de passe oublié : choix du nouveau mot de passe ----------
function pageReinitialiser(): void
{
    global $langue; // créée par langue.php, utilisée par vues/entete.php

    $jetonLien = $_POST["jeton_lien"] ?? $_GET["jeton"] ?? "";
    $demande = $jetonLien !== "" ? demandeValide(hash("sha256", $jetonLien)) : false;
    $erreurs = [];

    if ($demande !== false && $_SERVER["REQUEST_METHOD"] === "POST") {
        $motDePasse = $_POST["mot_de_passe"] ?? "";
        $confirmation = $_POST["confirmation"] ?? "";

        if (!formulaireAuthentique()) {
            $erreurs["general"] = "La page a expiré. Merci de réessayer.";
        } else {
            $erreurs = verifierMotDePasse($motDePasse, $confirmation);
        }

        if ($erreurs === []) {
            modifierMotDePasse((int) $demande["id_utilisateur"], password_hash($motDePasse, PASSWORD_DEFAULT));
            marquerDemandeUtilisee((int) $demande["id_reinitialisation"]);

            $_SESSION["message"] = "Votre mot de passe est modifié. Vous pouvez vous connecter.";
            redirection("index.php?cible=utilisateurs&fonction=connexion");
        }
    }

    $titre = "Nouveau mot de passe";
    $lienValide = $demande !== false;
    $csrf = jetonCsrf();
    $longueurMin = MDP_LONGUEUR_MIN;
    require __DIR__ . "/../vues/reinitialiser_mdp.php";
}


// ==================== Vérifications ====================

// Lit les champs du formulaire d'inscription. Champ absent = texte vide.
function lireFormulaireInscription(): array
{
    $champs = ["prenom", "nom", "email", "telephone", "nom_atelier", "description_atelier",
               "adresse", "complement_adresse", "code_postal", "ville", "pays", "siret"];

    $valeurs = [];
    foreach ($champs as $champ) {
        $valeurs[$champ] = trim($_POST[$champ] ?? "");
    }

    // Le SIRET est souvent écrit avec des espaces : "123 456 789 00012" -> "12345678900012"
    $valeurs["siret"] = str_replace(" ", "", $valeurs["siret"]);
    // Pays par défaut pour le formulaire vide
    if ($valeurs["pays"] === "") {
        $valeurs["pays"] = "France";
    }
    return $valeurs;
}

// Vérifie le formulaire d'inscription.
// Retourne un tableau champ => message d'erreur (vide si tout est bon).
function verifierInscription(array $v, string $role): array
{
    $erreurs = [];

    // --- Champs communs ---
    if ($v["prenom"] === "" || mb_strlen($v["prenom"]) > 50) {
        $erreurs["prenom"] = "Indiquez votre prénom (50 caractères maximum).";
    }
    if ($v["nom"] === "" || mb_strlen($v["nom"]) > 50) {
        $erreurs["nom"] = "Indiquez votre nom (50 caractères maximum).";
    }

    if (!filter_var($v["email"], FILTER_VALIDATE_EMAIL) || mb_strlen($v["email"]) > 100) {
        $erreurs["email"] = "Saisissez une adresse e-mail valide, par exemple vous@exemple.fr.";
    } elseif (emailExiste($v["email"])) {
        $erreurs["email"] = "Un compte existe déjà avec cette adresse. Connectez-vous ou utilisez « Mot de passe oublié ».";
    }

    // Téléphone : chiffres, espaces, +, points et tirets, entre 10 et 20 caractères.
    if (!preg_match("/^[0-9 +.\-]{10,20}$/", $v["telephone"])) {
        $erreurs["telephone"] = "Saisissez un numéro de téléphone valide, par exemple 06 12 34 56 78.";
    }

    $erreurs += verifierMotDePasse($_POST["mot_de_passe"] ?? "", $_POST["confirmation"] ?? "");

    if (!isset($_POST["cgu"])) {
        $erreurs["cgu"] = "Vous devez accepter les conditions d'utilisation.";
    }

    // --- Champs en plus pour un artisan ---
    if ($role === "artisan") {
        if (mb_strlen($v["nom_atelier"]) > 100) {
            $erreurs["nom_atelier"] = "100 caractères maximum.";
        }
        if ($v["adresse"] === "" || mb_strlen($v["adresse"]) > 255) {
            $erreurs["adresse"] = "Indiquez le numéro et le nom de la voie.";
        }
        // Code postal : 5 chiffres en France, 4 en Belgique et en Suisse.
        if (!preg_match("/^[0-9]{4,5}$/", $v["code_postal"])) {
            $erreurs["code_postal"] = "Saisissez un code postal valide (4 ou 5 chiffres).";
        }
        if ($v["ville"] === "" || mb_strlen($v["ville"]) > 100) {
            $erreurs["ville"] = "Indiquez votre ville.";
        }
        if (!in_array($v["pays"], PAYS_AUTORISES, true)) {
            $erreurs["pays"] = "Choisissez un pays dans la liste.";
        }
        // SIRET : exactement 14 chiffres.
        if (!preg_match("/^[0-9]{14}$/", $v["siret"])) {
            $erreurs["siret"] = "Le SIRET contient exactement 14 chiffres.";
        } elseif (siretExiste($v["siret"])) {
            $erreurs["siret"] = "Ce SIRET est déjà utilisé par un compte artisan.";
        }
    }

    return $erreurs;
}

// Vérifie un nouveau mot de passe et sa confirmation.
function verifierMotDePasse(string $motDePasse, string $confirmation): array
{
    $erreurs = [];
    if (mb_strlen($motDePasse) < MDP_LONGUEUR_MIN) {
        $erreurs["mot_de_passe"] = "Le mot de passe doit contenir au moins " . MDP_LONGUEUR_MIN . " caractères.";
    } elseif ($motDePasse !== $confirmation) {
        $erreurs["confirmation"] = "Les deux mots de passe ne sont pas identiques.";
    }
    return $erreurs;
}

// Prépare le tableau envoyé au modèle creerUtilisateur().
// Pour un client, les champs de l'atelier restent vides (NULL en base).
function preparerDonneesInscription(array $v, string $role): array
{
    $estArtisan = $role === "artisan";

    return [
        "nom" => $v["nom"],
        "prenom" => $v["prenom"],
        "email" => mb_strtolower($v["email"]),
        "telephone" => $v["telephone"],
        // On ne stocke jamais le mot de passe en clair : password_hash le transforme.
        "mot_de_passe" => password_hash($_POST["mot_de_passe"], PASSWORD_DEFAULT),
        "role" => $role,
        "nom_atelier" => $estArtisan ? valeurOuNull($v["nom_atelier"]) : null,
        "description_atelier" => $estArtisan ? valeurOuNull($v["description_atelier"]) : null,
        "adresse" => $estArtisan ? $v["adresse"] : null,
        "complement_adresse" => $estArtisan ? valeurOuNull($v["complement_adresse"]) : null,
        "code_postal" => $estArtisan ? $v["code_postal"] : null,
        "ville" => $estArtisan ? $v["ville"] : null,
        "pays" => $estArtisan ? $v["pays"] : null,
        "siret" => $estArtisan ? $v["siret"] : null,
    ];
}

// Texte vide -> NULL (champ facultatif laissé vide).
function valeurOuNull(string $texte): ?string
{
    return $texte === "" ? null : $texte;
}


// ==================== Session et sécurité ====================

// Les trois rôles de la table utilisateur (colonne role) :
//   client  : achète et réserve des ateliers
//   artisan : en plus, vend ses produits et propose des événements
//   admin   : gère le site (back office). Ne peut pas s'inscrire par le site :
//             un admin est créé directement en base (voir donnees_test.sql).

// Page d'arrivée après la connexion, selon le rôle.
function pageDuRole(string $role): string
{
    if ($role === "admin") {
        return "index.php?cible=admin_faq";
    }
    // Client et artisan : accueil, en attendant leur espace personnel.
    return "index.php";
}

// Nom du rôle pour les messages affichés.
function nomDuRole(string $role): string
{
    $noms = ["client" => "client", "artisan" => "artisan", "admin" => "administrateur"];
    return $noms[$role] ?? "client";
}

// Vrai si quelqu'un est connecté.
function estConnecte(): bool
{
    return isset($_SESSION["utilisateur"]);
}

// Connecte l'utilisateur : ce qu'on garde dans la session pour les autres pages.
function ouvrirSession(array $utilisateur): void
{
    // Nouvel identifiant de session à chaque connexion (protège contre le vol de session).
    session_regenerate_id(true);

    $_SESSION["utilisateur"] = [
        "id" => (int) $utilisateur["id_utilisateur"],
        "prenom" => $utilisateur["prenom"],
        "nom" => $utilisateur["nom"],
        "role" => $utilisateur["role"],
    ];
    unset($_SESSION["echecs"], $_SESSION["dernier_echec"]);
}

// Jeton anti-CSRF : un code secret rangé dans la session et caché dans chaque formulaire.
// Un autre site ne le connaît pas, donc il ne peut pas envoyer le formulaire à notre place.
// Même jeton que le back office FAQ ($_SESSION["csrf"], champ caché "csrf").
function jetonCsrf(): string
{
    if (!isset($_SESSION["csrf"])) {
        $_SESSION["csrf"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["csrf"];
}

// Vrai si le formulaire envoyé contient le bon jeton.
// hash_equals compare deux textes de façon sûre (même durée quel que soit le résultat).
function formulaireAuthentique(): bool
{
    return isset($_SESSION["csrf"], $_POST["csrf"])
        && hash_equals($_SESSION["csrf"], $_POST["csrf"]);
}

// Compte les mots de passe faux de cette session.
function noterEchec(): void
{
    $_SESSION["echecs"] = ($_SESSION["echecs"] ?? 0) + 1;
    $_SESSION["dernier_echec"] = time();
}

// Vrai si on a raté trop de fois il y a moins d'une minute.
function tropDEssais(): bool
{
    $echecs = $_SESSION["echecs"] ?? 0;
    $depuis = time() - ($_SESSION["dernier_echec"] ?? 0);

    if ($echecs >= ESSAIS_MAX && $depuis < ATTENTE_SECONDES) {
        return true;
    }
    if ($depuis >= ATTENTE_SECONDES) {
        $_SESSION["echecs"] = 0; // la minute est passée : on repart de zéro
    }
    return false;
}

// Envoie l'utilisateur vers une autre page et arrête le script.
function redirection(string $adresse): never
{
    header("Location: " . $adresse);
    exit;
}

// Vrai si le site tourne sur l'ordinateur (XAMPP), pas sur le vrai serveur.
function estEnLocal(): bool
{
    return in_array($_SERVER["SERVER_NAME"] ?? "", ["localhost", "127.0.0.1"], true);
}


// ==================== E-mail ====================

// Envoie l'e-mail avec le lien de réinitialisation. Retourne true si l'envoi a marché.
function envoyerMailReinitialisation(string $email, string $prenom, string $lien): bool
{
    $sujet = "Atelya - Réinitialiser votre mot de passe";

    $message = "Bonjour " . $prenom . ",\n\n"
        . "Vous avez demandé à changer votre mot de passe Atelya.\n"
        . "Cliquez sur ce lien pour en choisir un nouveau (valable 1 heure) :\n\n"
        . $lien . "\n\n"
        . "Si vous n'êtes pas à l'origine de cette demande, ignorez cet e-mail :\n"
        . "votre mot de passe actuel reste valable.\n\n"
        . "L'équipe Atelya";

    $entetes = "From: Atelya <" . MAIL_EXPEDITEUR . ">\r\n"
        . "Content-Type: text/plain; charset=UTF-8";

    // mb_encode_mimeheader : permet les accents dans le sujet de l'e-mail.
    // Le @ cache l'avertissement PHP si aucun serveur mail n'est configuré (cas de XAMPP) :
    // on gère l'échec nous-mêmes grâce à la valeur retournée.
    $envoye = @mail($email, mb_encode_mimeheader($sujet, "UTF-8"), $message, $entetes);

    if (!$envoye) {
        error_log("Atelya : e-mail de réinitialisation non envoyé à " . $email);
    }
    return $envoye;
}
