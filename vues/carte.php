<?php require __DIR__ . "/entete.php"; ?>
<h1><?= htmlspecialchars($titre) ?></h1>

<!-- La librairie Leaflet : son CSS et son JS, chargés depuis Internet -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<!-- La zone où la carte va s'afficher -->
<div id="carte"></div>

<p class="legende-carte">
  <span class="pastille pastille-artisan"></span> <?= htmlspecialchars(t("carte_artisans")) ?>
  <span class="pastille pastille-evenement"></span> <?= htmlspecialchars(t("carte_evenements")) ?>
</p>

<script>
  // 1. Créer la carte dans la div "carte", centrée sur la France (latitude, longitude), zoom 6
  const carte = L.map("carte").setView([46.6, 2.5], 6);

  // 2. Le fond de carte : les images viennent d'OpenStreetMap (gratuit)
  L.tileLayer("https://tile.openstreetmap.org/{z}/{x}/{y}.png", {
    attribution: "&copy; OpenStreetMap"
  }).addTo(carte);
    // 3. Les données envoyées par PHP (json_encode transforme le tableau PHP en tableau JS)
  const artisans = <?= json_encode($artisans, JSON_HEX_TAG) ?>;
  const evenements = <?= json_encode($evenements, JSON_HEX_TAG) ?>;
  const motLe = <?= json_encode(t("carte_le"), JSON_HEX_TAG) ?>;
  const locale = <?= json_encode(t("carte_locale"), JSON_HEX_TAG) ?>;
    // 4. Un marqueur par artisan
   for (const artisan of artisans) {
    const texte = document.createElement("p");
    texte.textContent = artisan.prenom + " " + artisan.nom + " – " + artisan.description_atelier + " (" + artisan.ville + ")";
    L.circleMarker([artisan.latitude, artisan.longitude], { color: "#fff", weight: 2, fillColor: "#6a8e7e", fillOpacity: 0.9, radius: 9 }).addTo(carte).bindPopup(texte);
  }
    // 5. Un rond terracotta par événement
  for (const evenement of evenements) {
    const texte = document.createElement("p");
    texte.textContent = evenement.titre + " – " + evenement.ville + " – " + motLe + " " + new Date(evenement.date_evenement).toLocaleDateString(locale) + " – " + evenement.prix + " €";
    L.circleMarker([evenement.latitude, evenement.longitude], { color: "#fff", weight: 2, fillColor: "#a8432a", fillOpacity: 0.9, radius: 9 }).addTo(carte).bindPopup(texte);
  }
</script>


<?php require __DIR__ . "/pied.php"; ?>