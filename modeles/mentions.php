<?php
declare(strict_types=1);

require_once __DIR__ . "/connexion.php";

function lireMentions(): array|false
{
    return connexion()
        ->query("SELECT id_mention, contenu FROM mentions_legales LIMIT 1")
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