<?php
declare(strict_types=1);

require_once __DIR__ . "/../modeles/mes_ateliers.php";

// Contrôleur de la gestion des événements (TACHE-32), sur le modèle du back office FAQ (admin_faq.php).
// Il lit l'URL et le formulaire, vérifie les droits, appelle le modèle et choisit la vue. Ni SQL ni HTML ici.
//
// index.php?cible=mes_ateliers                               -> mes événements (liste)
// index.php?cible=mes_ateliers&fonction=ajouter              -> formulaire vide
// index.php?cible=mes_ateliers&fonction=modifier&id=3        -> formulaire rempli
// index.php?cible=mes_ateliers&fonction=supprimer            -> suppression (POST uniquement)
// index.php?cible=mes_ateliers&fonction=inscrits&id=3        -> personnes inscrites

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. Réservé aux artisans et aux admins. Le rôle est rangé dans la session à la connexion
//    (voir ouvrirSession() dans controleurs/utilisateurs.php).
$role = $_SESSION["utilisateur"]["role"] ?? "";
if (!in_array($role, ["artisan", "admin"], true)) {
    // Pas connecté : on l'envoie vers la page de connexion. Connecté mais client : accès refusé.
    if ($role === "") {
        header("Location: index.php?cible=utilisateurs&fonction=connexion");
        exit;
    }
    afficherErreurAteliers(403, t("mes_ateliers_acces_refuse_titre"), t("mes_ateliers_acces_refuse"));
    exit;
}
$idUtilisateur = (int) $_SESSION["utilisateur"]["id"];
$estAdmin = ($role === "admin");

// 2. Jeton anti-CSRF : le même que le reste du site ($_SESSION["csrf"], champ caché "csrf").
if (empty($_SESSION["csrf"])) {
    $_SESSION["csrf"] = bin2hex(random_bytes(32));
}
$csrf = $_SESSION["csrf"];

$messagesSucces = [
    "ajoute"   => t("mes_ateliers_succes_ajoute"),
    "modifie"  => t("mes_ateliers_succes_modifie"),
    "supprime" => t("mes_ateliers_succes_supprime"),
];

$fonction = $_GET["fonction"] ?? "liste";

switch ($fonction) {
    case "liste":
        $evenements = listeEvenementsGestion($idUtilisateur, $estAdmin);
        $succes = $messagesSucces[$_GET["succes"] ?? ""] ?? "";
        $titre = t("mes_ateliers_titre");
        require __DIR__ . "/../vues/mes_ateliers_liste.php";
        break;

    case "ajouter":
    case "modifier":
        $modification = ($fonction === "modifier");
        $id = (int) ($_GET["id"] ?? 0);
        $erreurs = [];
        // Valeurs par défaut du formulaire vide
        $evenement = [
            "titre" => "", "type" => "atelier", "description" => "", "date_evenement" => "",
            "adresse" => "", "ville" => "", "latitude" => "", "longitude" => "",
            "nb_places" => "10", "prix" => "0",
        ];

        if ($modification) {
            $existant = evenementAutorise($id, $idUtilisateur, $estAdmin);
            if ($existant === null) {
                break; // la page d'erreur est déjà affichée
            }
            // La base renvoie "2027-01-16 10:00:00", le champ datetime-local attend "2027-01-16T10:00"
            $existant["date_evenement"] = date("Y-m-d\TH:i", strtotime($existant["date_evenement"]));
            foreach ($existant as $cle => $valeur) { $evenement[$cle] = (string) $valeur; }
        }

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            // On garde ce que l'utilisateur a tapé, pour le réafficher s'il y a une erreur
            foreach (["titre", "type", "description", "date_evenement", "adresse", "ville",
                      "latitude", "longitude", "nb_places", "prix"] as $champ) {
                $evenement[$champ] = trim((string) ($_POST[$champ] ?? ""));
            }
            // Accepte "65,50" comme "65.50" (virgule française)
            $evenement["prix"] = str_replace(",", ".", $evenement["prix"]);
            $evenement["latitude"] = str_replace(",", ".", $evenement["latitude"]);
            $evenement["longitude"] = str_replace(",", ".", $evenement["longitude"]);

            if (!hash_equals($csrf, $_POST["csrf"] ?? "")) {
                $erreurs[] = t("mes_ateliers_err_session");
            } else {
                $erreurs = verifierEvenement($evenement, $modification ? nombreInscrits($id) : 0);
            }

            if ($erreurs === []) {
                // Format attendu par MySQL : "2027-01-16 10:00:00"
                $aEnregistrer = $evenement;
                $aEnregistrer["date_evenement"] = str_replace("T", " ", $evenement["date_evenement"]) . ":00";

                if ($modification) {
                    modifierEvenement($id, $aEnregistrer);
                    header("Location: index.php?cible=mes_ateliers&fonction=liste&succes=modifie");
                } else {
                    ajouterEvenement($idUtilisateur, $aEnregistrer);
                    header("Location: index.php?cible=mes_ateliers&fonction=liste&succes=ajoute");
                }
                exit;
            }
        }

        $types = TYPES_EVENEMENT;
        $titre = $modification ? t("mes_ateliers_titre_modifier") : t("mes_ateliers_titre_ajouter");
        $clesJs = ["mes_ateliers_err_obligatoire", "mes_ateliers_err_date_passee", "mes_ateliers_err_places",
                   "mes_ateliers_err_coordonnees", "mes_ateliers_confirmer_suppression"];
        require __DIR__ . "/../vues/mes_ateliers_form.php";
        break;

    case "supprimer":
        // Suppression uniquement en POST + jeton CSRF (un simple lien ne peut pas supprimer)
        if ($_SERVER["REQUEST_METHOD"] !== "POST" || !hash_equals($csrf, $_POST["csrf"] ?? "")) {
            afficherErreurAteliers(400, t("mes_ateliers_err_requete_titre"), t("mes_ateliers_err_suppression"));
            break;
        }
        $id = (int) ($_POST["id"] ?? 0);
        if (evenementAutorise($id, $idUtilisateur, $estAdmin) !== null) {
            supprimerEvenement($id);
            header("Location: index.php?cible=mes_ateliers&fonction=liste&succes=supprime");
            exit;
        }
        break;

    case "inscrits":
        $id = (int) ($_GET["id"] ?? 0);
        $evenement = evenementAutorise($id, $idUtilisateur, $estAdmin);
        if ($evenement === null) {
            break;
        }
        $inscrits = listeInscrits($id);
        $titre = t("mes_ateliers_titre_inscrits");
        require __DIR__ . "/../vues/mes_ateliers_inscrits.php";
        break;

    default:
        afficherErreurAteliers(404, t("mes_ateliers_introuvable_titre"), t("mes_ateliers_fonction_inconnue"));
}

// ---------- Fonctions du contrôleur ----------

// Retourne l'événement si l'utilisateur a le droit d'y toucher, sinon affiche l'erreur et retourne null.
// Un artisan ne peut gérer QUE ses propres événements : sans ce test, il suffirait de changer
// l'id dans l'adresse (…&id=5) pour modifier l'événement d'un autre artisan.
function evenementAutorise(int $id, int $idUtilisateur, bool $estAdmin): ?array
{
    $evenement = trouverEvenement($id);
    if ($evenement === null) {
        afficherErreurAteliers(404, t("mes_ateliers_introuvable_titre"), t("mes_ateliers_introuvable"));
        return null;
    }
    if (!$estAdmin && (int) $evenement["id_artisan"] !== $idUtilisateur) {
        afficherErreurAteliers(403, t("mes_ateliers_acces_refuse_titre"), t("mes_ateliers_pas_proprietaire"));
        return null;
    }
    return $evenement;
}

// Vérifie les champs côté serveur (le JavaScript aide l'utilisateur, mais on ne lui fait jamais confiance).
// Retourne la liste des messages d'erreur ; une liste vide veut dire que tout est bon.
function verifierEvenement(array $e, int $inscritsActuels): array
{
    $erreurs = [];

    if ($e["titre"] === "" || $e["adresse"] === "" || $e["ville"] === "" || $e["date_evenement"] === "") {
        $erreurs[] = t("mes_ateliers_err_obligatoire");
    }
    if (mb_strlen($e["titre"]) > 100 || mb_strlen($e["adresse"]) > 150 || mb_strlen($e["ville"]) > 100) {
        $erreurs[] = t("mes_ateliers_err_trop_long");
    }
    if (!in_array($e["type"], TYPES_EVENEMENT, true)) {
        $erreurs[] = t("mes_ateliers_err_type");
    }

    // Date : strtotime() transforme "2027-01-16T10:00" en nombre de secondes (false si la date est fausse).
    // On la compare à time(), le moment présent : elle doit être dans le futur.
    $timestamp = strtotime($e["date_evenement"]);
    if ($e["date_evenement"] !== "" && $timestamp === false) {
        $erreurs[] = t("mes_ateliers_err_date");
    } elseif ($timestamp !== false && $timestamp <= time()) {
        $erreurs[] = t("mes_ateliers_err_date_passee");
    }

    // Places : un nombre entier >= 1, et pas moins que le nombre de personnes déjà inscrites
    $places = filter_var($e["nb_places"], FILTER_VALIDATE_INT, ["options" => ["min_range" => 1, "max_range" => 10000]]);
    if ($places === false) {
        $erreurs[] = t("mes_ateliers_err_places");
    } elseif ($places < $inscritsActuels) {
        $erreurs[] = str_replace("{nombre}", (string) $inscritsActuels, t("mes_ateliers_err_places_inscrits"));
    }

    // Prix : un nombre >= 0 (0 = gratuit)
    $prix = filter_var($e["prix"], FILTER_VALIDATE_FLOAT);
    if ($prix === false || $prix < 0 || $prix > 999999) {
        $erreurs[] = t("mes_ateliers_err_prix");
    }

    // Coordonnées : facultatives, mais les deux ensemble et dans les bonnes plages
    // (sans elles, l'événement n'apparaît pas sur la carte de TACHE-34)
    if ($e["latitude"] !== "" || $e["longitude"] !== "") {
        $lat = filter_var($e["latitude"], FILTER_VALIDATE_FLOAT);
        $lon = filter_var($e["longitude"], FILTER_VALIDATE_FLOAT);
        if ($lat === false || $lon === false || $lat < -90 || $lat > 90 || $lon < -180 || $lon > 180) {
            $erreurs[] = t("mes_ateliers_err_coordonnees");
        }
    }

    return $erreurs;
}

// Affiche la page d'erreur commune du site avec le bon code HTTP.
function afficherErreurAteliers(int $code, string $titrePage, string $texte): void
{
    global $langue;          // utilisé par vues/entete.php
    http_response_code($code);
    $titre = $titrePage;
    $message = $texte;
    require __DIR__ . "/../vues/erreur.php";
}
