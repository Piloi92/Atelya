<?php
declare(strict_types=1);

require_once __DIR__ . "/connexion.php";

function listeArtisansCarte(): array
{
    return connexion()
        ->query("SELECT nom, prenom, description_atelier, ville, latitude, longitude FROM utilisateur WHERE role='artisan' AND latitude is not NULL")
        ->fetchAll();
}

function listeEvenementsCarte() : array
{
    return connexion()
        ->query("SELECT titre, type, date_evenement, ville, latitude, longitude, prix FROM evenement WHERE statut='publie' AND latitude is not NULL")
        ->fetchAll();
}