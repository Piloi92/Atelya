<?php
declare(strict_types=1);

require_once __DIR__ . "/connexion.php";

// Modèle Mentions légales : la table "mentions_legales" ne contient qu'une ligne.

// Renvoie la ligne des mentions, ou false si elle n'existe pas encore.
function lireMentions(): array|false
{
    return connexion()
        ->query("SELECT id_mention, contenu, date_modification FROM mentions_legales LIMIT 1")
        ->fetch();
}

function modifierMentions(int $id, string $contenu): void
{
    $stmt = connexion()->prepare("UPDATE mentions_legales SET contenu = :contenu WHERE id_mention = :id");
    $stmt->execute([
        "contenu" => $contenu,
        "id"      => $id,
    ]);
}

// Utilisé seulement si la table est vide (base installée sans les données de test).
function creerMentions(string $contenu): void
{
    $stmt = connexion()->prepare("INSERT INTO mentions_legales (contenu) VALUES (:contenu)");
    $stmt->execute(["contenu" => $contenu]);
}
