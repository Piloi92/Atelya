<?php
declare(strict_types=1);

require_once __DIR__ . "/connexion.php";

// Même connexion PDO que modeles/faq.php : la fonction connexion().

function listeFaqAdmin(): array
{
    $sql = "SELECT id_faq, question, reponse, ordre_affichage
            FROM faq ORDER BY ordre_affichage ASC, id_faq ASC";
    return connexion()->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}

function trouverFaq(int $id): ?array
{
    $st = connexion()->prepare("SELECT id_faq, question, reponse, ordre_affichage
                          FROM faq WHERE id_faq = :id");
    $st->execute([":id" => $id]);
    $ligne = $st->fetch(PDO::FETCH_ASSOC);
    return $ligne ?: null;
}

function prochainOrdreFaq(): int
{
    return (int) connexion()->query("SELECT COALESCE(MAX(ordre_affichage), 0) + 1 FROM faq")->fetchColumn();
}

function ajouterFaq(string $question, string $reponse, int $ordre): void
{
    $st = connexion()->prepare("INSERT INTO faq (question, reponse, ordre_affichage)
                          VALUES (:q, :r, :o)");
    $st->execute([":q" => $question, ":r" => $reponse, ":o" => $ordre]);
}

function modifierFaq(int $id, string $question, string $reponse, int $ordre): void
{
    $st = connexion()->prepare("UPDATE faq
                          SET question = :q, reponse = :r, ordre_affichage = :o
                          WHERE id_faq = :id");
    $st->execute([":q" => $question, ":r" => $reponse, ":o" => $ordre, ":id" => $id]);
}

function supprimerFaq(int $id): void
{
    $st = connexion()->prepare("DELETE FROM faq WHERE id_faq = :id");
    $st->execute([":id" => $id]);
}
