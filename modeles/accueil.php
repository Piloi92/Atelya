<?php
declare(strict_types=1);

require_once __DIR__ . "/connexion.php";

function derniersProduits(): array
{
    return connexion()
        ->query("
            SELECT p.nom, p.prix, u.prenom, u.nom AS nom_artisan, u.ville
            FROM produit p
            JOIN utilisateur u ON p.id_artisan = u.id_utilisateur
            WHERE p.statut = 'publie'
            ORDER BY p.id_produit DESC
            LIMIT 4
        ")
        ->fetchAll();
}