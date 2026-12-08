<?php
declare(strict_types=1);

// À ADAPTER : utiliser la même connexion PDO que modeles/faq.php (listeFaq).
// Ici on suppose une fonction bdd() qui renvoie un objet PDO.
// Colonne clé primaire supposée : id_faq (à vérifier dans atelya.sql).

function listeFaqAdmin(): array
{
    $sql = "SELECT id_faq, question, reponse, ordre_affichage
            FROM faq ORDER BY ordre_affichage ASC, id_faq ASC";
    return bdd()->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}

function trouverFaq(int $id): ?array
{
    $st = bdd()->prepare("SELECT id_faq, question, reponse, ordre_affichage
                          FROM faq WHERE id_faq = :id");
    $st->execute([":id" => $id]);
    $ligne = $st->fetch(PDO::FETCH_ASSOC);
    return $ligne ?: null;
}

function prochainOrdreFaq(): int
{
    return (int) bdd()->query("SELECT COALESCE(MAX(ordre_affichage), 0) + 1 FROM faq")->fetchColumn();
}

function ajouterFaq(string $question, string $reponse, int $ordre): void
{
    $st = bdd()->prepare("INSERT INTO faq (question, reponse, ordre_affichage)
                          VALUES (:q, :r, :o)");
    $st->execute([":q" => $question, ":r" => $reponse, ":o" => $ordre]);
}

function modifierFaq(int $id, string $question, string $reponse, int $ordre): void
{
    $st = bdd()->prepare("UPDATE faq
                          SET question = :q, reponse = :r, ordre_affichage = :o
                          WHERE id_faq = :id");
    $st->execute([":q" => $question, ":r" => $reponse, ":o" => $ordre, ":id" => $id]);
}

function supprimerFaq(int $id): void
{
    $st = bdd()->prepare("DELETE FROM faq WHERE id_faq = :id");
    $st->execute([":id" => $id]);
}
