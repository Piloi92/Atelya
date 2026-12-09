<?php
declare(strict_types=1);

// 1. Les langues autorisées (liste blanche)
const LANGUES = ["fr", "en"];

// 2. Si l'adresse contient ?lang=..., et que c'est une langue autorisée, on la retient dans la session
if (isset($_GET["lang"]) && in_array($_GET["lang"], LANGUES, true)) {
    $_SESSION["lang"] = $_GET["lang"];
}
// Langue déjà choisie avec le bouton ? On la garde.
$langue = $_SESSION["lang"] ?? null;

// Sinon : première visite, on regarde la langue du navigateur (ex. "en-US,en;q=0.9")
if ($langue === null) {
    $navigateur = substr($_SERVER["HTTP_ACCEPT_LANGUAGE"] ?? "", 0, 2);   // garde les 2 premières lettres : "en"
    $langue = in_array($navigateur, LANGUES, true) ? $navigateur : "fr"; // autorisée ? sinon français
}

// 3. On charge le bon fichier de traduction
$traductions = require __DIR__ . "/lang/" . $langue . ".php";
$francais = require __DIR__ . "/lang/fr.php"; // secours si une clé manque en anglais

// La fonction qui renvoie un texte traduit à partir de sa clé
function t(string $cle): string
{
    global $traductions, $francais;
    return $traductions[$cle] ?? $francais[$cle] ?? $cle;
}