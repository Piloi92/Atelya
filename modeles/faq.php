<?php
declare(strict_types=1);

require_once __DIR__ . "/connexion.php";

// Modèle FAQ : uniquement du SQL, retourne des tableaux, jamais de HTML.

function listeFaq(): array
{
    return connexion()
        ->query("SELECT id_faq, question, reponse FROM faq ORDER BY ordre_affichage, id_faq")
        ->fetchAll();
}
