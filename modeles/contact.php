<?php
declare(strict_types=1);

require_once __DIR__ . "/connexion.php";

// Modèle Contact : seul fichier qui parle à la table "message_contact".
// Colonne "traite" : 0 = message à traiter, 1 = message traité par l'équipe.

function enregistrerMessageContact(string $nom, string $email, string $sujet, string $contenu): void
{
    $stmt = connexion()->prepare(
        "INSERT INTO message_contact (nom, email, sujet, contenu)
         VALUES (:nom, :email, :sujet, :contenu)"
    );
    $stmt->execute([
        "nom"     => $nom,
        "email"   => $email,
        "sujet"   => $sujet,
        "contenu" => $contenu,
    ]);
}

// Tous les messages : ceux à traiter d'abord, puis les plus récents en premier.
function listeMessagesContact(): array
{
    return connexion()
        ->query("SELECT id_contact, nom, email, sujet, contenu, date_envoi, traite
                 FROM message_contact
                 ORDER BY traite ASC, date_envoi DESC, id_contact DESC")
        ->fetchAll();
}

function nombreMessagesATraiter(): int
{
    return (int) connexion()
        ->query("SELECT COUNT(*) FROM message_contact WHERE traite = 0")
        ->fetchColumn();
}

// $traite : true = marquer comme traité, false = remettre à traiter.
function changerEtatMessageContact(int $id, bool $traite): void
{
    $stmt = connexion()->prepare("UPDATE message_contact SET traite = :traite WHERE id_contact = :id");
    $stmt->execute([
        "traite" => $traite ? 1 : 0,
        "id"     => $id,
    ]);
}

function supprimerMessageContact(int $id): void
{
    $stmt = connexion()->prepare("DELETE FROM message_contact WHERE id_contact = :id");
    $stmt->execute(["id" => $id]);
}
