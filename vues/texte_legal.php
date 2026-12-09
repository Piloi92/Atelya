<?php
/*
 * Outils d'affichage partagés par les pages CGU et Mentions légales.
 *
 * Le texte est rangé en base comme du texte simple. Trois règles d'écriture :
 *   "## Titre"   -> un titre de section (il apparaît aussi dans le sommaire)
 *   "- élément"  -> un élément de liste à puces
 *   autre ligne  -> un paragraphe
 * Une ligne vide ne fait rien. Aucun HTML n'est accepté : tout passe par htmlspecialchars().
 */

// Découpe le texte en sections. Renvoie un tableau comme :
// [ ["titre" => "Objet", "ancre" => "section-1", "blocs" => [ ["type" => "p", "texte" => "..."], ... ]], ... ]
function decouperTexteLegal(string $texte): array
{
    $sections = [];
    // Section de départ, sans titre, pour le texte écrit avant le premier "## "
    $courante = ["titre" => "", "ancre" => "", "blocs" => []];

    foreach (explode("\n", $texte) as $ligne) {
        $ligne = trim($ligne);

        if ($ligne === "") {
            continue;
        }

        if (str_starts_with($ligne, "## ")) {
            // Nouveau titre : on range la section en cours et on en ouvre une autre
            if ($courante["titre"] !== "" || $courante["blocs"] !== []) {
                $sections[] = $courante;
            }
            $numero = count($sections) + 1;
            $courante = ["titre" => substr($ligne, 3), "ancre" => "section-" . $numero, "blocs" => []];
        } elseif (str_starts_with($ligne, "- ")) {
            $element = substr($ligne, 2);
            $dernier = count($courante["blocs"]) - 1;
            // Si le bloc précédent est déjà une liste, on l'agrandit, sinon on en crée une
            if ($dernier >= 0 && $courante["blocs"][$dernier]["type"] === "liste") {
                $courante["blocs"][$dernier]["elements"][] = $element;
            } else {
                $courante["blocs"][] = ["type" => "liste", "elements" => [$element]];
            }
        } else {
            $courante["blocs"][] = ["type" => "p", "texte" => $ligne];
        }
    }

    if ($courante["titre"] !== "" || $courante["blocs"] !== []) {
        $sections[] = $courante;
    }
    return $sections;
}

// "2026-12-09 17:41:00" -> "9 décembre 2026"
function dateEnFrancais(string $dateSql): string
{
    $mois = ["janvier", "février", "mars", "avril", "mai", "juin", "juillet",
             "août", "septembre", "octobre", "novembre", "décembre"];
    $horodatage = strtotime($dateSql);
    $numeroMois = (int) date("n", $horodatage);   // 1 à 12
    return date("j", $horodatage) . " " . $mois[$numeroMois - 1] . " " . date("Y", $horodatage);
}
