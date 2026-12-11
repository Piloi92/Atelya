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
        $titre = t("erreur_introuvable_titre");
        $message = t("erreur_fonction");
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
            $erreur = t("erreur_page_expiree");
        } elseif (tropDEssais()) {
            $erreur = t("connexion_err_essais");
        } else {
            $utilisateur = utilisateurParEmail($email);

            // password_verify compare le mot de passe tapé avec la version hachée en base.
            if ($utilisateur !== false && password_verify($motDePasse, $utilisateur["mot_de_passe"])) {
                ouvrirSession($utilisateur);
                // {prenom} et {role} sont remplacés par les vraies valeurs dans le texte traduit
                $_SESSION["message"] = str_replace(
                    ["{prenom}", "{role}"],
                    [$utilisateur["prenom"], nomDuRole($utilisateur["role"])],
                    t("connexion_message_ok")
                );
                // Chaque rôle arrive sur sa page : l'admin sur le back office, les autres sur l'accueil.
                redirection(pageDuRole($utilisateur["role"]));
            }

            // Même message que l'e-mail ou le mot de passe soit faux :
            // on ne révèle pas quels e-mails ont un compte.
            noterEchec();
            $erreur = t("connexion_err_identifiants");
        }
    }

    $titre = t("connexion_titre");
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
            $erreurs["general"] = t("erreur_page_expiree");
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
            $_SESSION["message"] = str_replace("{prenom}", $valeurs["prenom"], t("inscription_message_ok"));
            redirection("index.php");
        }
    }

    $titre = t($role === "artisan" ? "inscription_titre_artisan" : "inscription_titre_client");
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
        $_SESSION["message"] = t("connexion_message_deconnexion");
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
            $erreur = t("erreur_page_expiree");
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreur = t("compte_err_email");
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

    $titre = t("mdp_oublie_titre");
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
            $erreurs["general"] = t("erreur_page_expiree");
        } else {
            $erreurs = verifierMotDePasse($motDePasse, $confirmation);
        }

        if ($erreurs === []) {
            modifierMotDePasse((int) $demande["id_utilisateur"], password_hash($motDePasse, PASSWORD_DEFAULT));
            marquerDemandeUtilisee((int) $demande["id_reinitialisation"]);

            $_SESSION["message"] = t("reinit_message_ok");
            redirection("index.php?cible=utilisateurs&fonction=connexion");
        }
    }

    $titre = t("reinit_titre");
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
        $erreurs["prenom"] = t("inscription_err_prenom");
    }
    if ($v["nom"] === "" || mb_strlen($v["nom"]) > 50) {
        $erreurs["nom"] = t("inscription_err_nom");
    }

    if (!filter_var($v["email"], FILTER_VALIDATE_EMAIL) || mb_strlen($v["email"]) > 100) {
        $erreurs["email"] = t("compte_err_email");
    } elseif (emailExiste($v["email"])) {
        $erreurs["email"] = t("inscription_err_email_existe");
    }

    // Téléphone : chiffres, espaces, +, points et tirets, entre 10 et 20 caractères.
    if (!preg_match("/^[0-9 +.\-]{10,20}$/", $v["telephone"])) {
        $erreurs["telephone"] = t("inscription_err_telephone");
    }

    $erreurs += verifierMotDePasse($_POST["mot_de_passe"] ?? "", $_POST["confirmation"] ?? "");

    if (!isset($_POST["cgu"])) {
        $erreurs["cgu"] = t("inscription_err_cgu");
    }

    // --- Champs en plus pour un artisan ---
    if ($role === "artisan") {
        if (mb_strlen($v["nom_atelier"]) > 100) {
            $erreurs["nom_atelier"] = t("inscription_err_nom_atelier");
        }
        if ($v["adresse"] === "" || mb_strlen($v["adresse"]) > 255) {
            $erreurs["adresse"] = t("inscription_err_adresse");
        }
        // Code postal : 5 chiffres en France, 4 en Belgique et en Suisse.
        if (!preg_match("/^[0-9]{4,5}$/", $v["code_postal"])) {
            $erreurs["code_postal"] = t("inscription_err_code_postal");
        }
        if ($v["ville"] === "" || mb_strlen($v["ville"]) > 100) {
            $erreurs["ville"] = t("inscription_err_ville");
        }
        if (!in_array($v["pays"], PAYS_AUTORISES, true)) {
            $erreurs["pays"] = t("inscription_err_pays");
        }
        // SIRET : exactement 14 chiffres.
        if (!preg_match("/^[0-9]{14}$/", $v["siret"])) {
            $erreurs["siret"] = t("inscription_err_siret");
        } elseif (siretExiste($v["siret"])) {
            $erreurs["siret"] = t("inscription_err_siret_existe");
        }
    }

    return $erreurs;
}

// Vérifie un nouveau mot de passe et sa confirmation.
function verifierMotDePasse(string $motDePasse, string $confirmation): array
{
    $erreurs = [];
    if (mb_strlen($motDePasse) < MDP_LONGUEUR_MIN) {
        $erreurs["mot_de_passe"] = str_replace("{min}", (string) MDP_LONGUEUR_MIN, t("compte_err_mdp_court"));
    } elseif ($motDePasse !== $confirmation) {
        $erreurs["confirmation"] = t("compte_err_mdp_differents");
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

// Nom du rôle pour les messages affichés (traduit : compte_role_client, compte_role_artisan, compte_role_admin).
function nomDuRole(string $role): string
{
    if (!in_array($role, ["client", "artisan", "admin"], true)) {
        $role = "client";
    }
    return t("compte_role_" . $role);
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
    // L'e-mail est écrit dans la langue choisie sur le site au moment de la demande.
    $sujet = t("mdp_oublie_mail_sujet");
    $message = str_replace(["{prenom}", "{lien}"], [$prenom, $lien], t("mdp_oublie_mail_texte"));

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
