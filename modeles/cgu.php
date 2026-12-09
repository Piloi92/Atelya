<?php
declare(strict_types=1);

require_once __DIR__ . "/connexion.php";

// Modèle CGU : seul fichier qui parle à la table "cgu".
// Chaque publication ajoute une nouvelle ligne (une version).
// On garde l'historique : la version affichée est la plus récente.

// Renvoie la dernière version publiée, ou false s'il n'y en a aucune.
function derniereCgu(): array|false
{
    return connexion()
        ->query("SELECT id_cgu, version, contenu, date_publication
                 FROM cgu
                 ORDER BY date_publication DESC, id_cgu DESC
                 LIMIT 1")
        ->fetch();
}

// Renvoie toutes les versions, de la plus récente à la plus ancienne (sans le texte).
function listeVersionsCgu(): array
{
    return connexion()
        ->query("SELECT id_cgu, version, date_publication
                 FROM cgu
                 ORDER BY date_publication DESC, id_cgu DESC")
        ->fetchAll();
}

// Publie une nouvelle version. La date est mise par MySQL (valeur par défaut).
function ajouterVersionCgu(string $version, string $contenu): void
{
    $stmt = connexion()->prepare("INSERT INTO cgu (version, contenu) VALUES (:version, :contenu)");
    $stmt->execute([
        "version" => $version,
        "contenu" => $contenu,
    ]);
}

// Vrai si ce numéro de version a déjà été publié.
function versionCguExiste(string $version): bool
{
    $stmt = connexion()->prepare("SELECT COUNT(*) FROM cgu WHERE version = :version");
    $stmt->execute(["version" => $version]);
    return (int) $stmt->fetchColumn() > 0;
}
