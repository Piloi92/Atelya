<?php
declare(strict_types=1);

require_once __DIR__ . "/../modeles/mentions.php";

<<<<<<< HEAD
// Réservé aux administrateurs : le rôle est rangé dans la session à la connexion
// (voir ouvrirSession() dans controleurs/utilisateurs.php).
if (($_SESSION["utilisateur"]["role"] ?? "") !== "admin") {
=======
if (($_SESSION["role"] ?? "") !== "admin") {
>>>>>>> 1dae7f51052d85189a4a56d22405281f7c7c694a
    http_response_code(403);
    $titre = "Accès refusé";
    $message = "Cette page est réservée aux administrateurs.";
    require __DIR__ . "/../vues/erreur.php";
    exit;
}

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