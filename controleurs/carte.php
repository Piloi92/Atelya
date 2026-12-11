<?php
declare(strict_types=1);

require_once __DIR__ . "/../modeles/carte.php";

$artisans = listeArtisansCarte();
$evenements = listeEvenementsCarte();
$titre = t("carte_titre");
require __DIR__ . "/../vues/carte.php";