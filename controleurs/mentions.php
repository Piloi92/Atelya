<?php
declare(strict_types=1);

require_once __DIR__ . "/../modeles/mentions.php";

$erreur = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $contenu = trim($_POST["contenu"] ?? "");
    $id = (int) ($_POST["id_mention"] ?? 0);

    if ($contenu === "") {
        $erreur = "Le texte ne peut pas être vide";
    } else {
        modifierMentions($id, $contenu);
        header("Location: index.php?cible=mentions&ok=1");
        exit;
    }
}

$mentions = lireMentions();
$titre = "Modifier les mentions légales";
require __DIR__ . "/../vues/mentions_admin.php";