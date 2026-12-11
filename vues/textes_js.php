<?php
/* Donne au JavaScript les textes traduits dont il a besoin.
   Variable reçue : $clesJs = liste des clés de lang/fr.php utilisées par le JavaScript.
   Le JavaScript lit ce bloc avec JSON.parse() (fonction lireTextes() dans js/utilisateurs.js et js/contact.js).
   Les options JSON_HEX_* transforment < > & ' " en codes : un texte ne peut pas fermer la balise <script>. */
$textesJs = [];
foreach ($clesJs as $cle) {
    $textesJs[$cle] = t($cle);
}
?>
<script id="textes-js" type="application/json"><?= json_encode($textesJs, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
