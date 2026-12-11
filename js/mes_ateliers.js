// Gestion des événements (TACHE-32) : vérification du formulaire + confirmation avant suppression.
// Le PHP refait toutes les vérifications : le JavaScript sert seulement à aider l'utilisateur.

// Textes traduits écrits par le PHP dans la balise <script id="textes-js"> (vues/textes_js.php).
const TEXTES = lireTextes();

function lireTextes() {
  const bloc = document.getElementById("textes-js");
  return bloc === null ? {} : JSON.parse(bloc.textContent);
}

document.addEventListener("DOMContentLoaded", function () {
  // Page liste : chaque bouton « Supprimer » demande une confirmation
  document.querySelectorAll(".form-suppression").forEach(function (formulaire) {
    formulaire.addEventListener("submit", function (evenement) {
      if (!confirm(TEXTES.mes_ateliers_confirmer_suppression)) {
        evenement.preventDefault(); // l'utilisateur a cliqué sur « Annuler » : on n'envoie pas
      }
    });
  });

  // Page formulaire : vérification avant l'envoi
  const formulaire = document.getElementById("formulaire-atelier");
  if (formulaire !== null) {
    formulaire.addEventListener("submit", verifierFormulaire);
  }
});

// Bloque l'envoi et affiche le premier problème trouvé.
function verifierFormulaire(evenement) {
  const formulaire = evenement.target;
  const message = verifierChamps(formulaire);
  const zoneErreur = document.getElementById("erreur-atelier");

  if (message !== "") {
    evenement.preventDefault();
    zoneErreur.textContent = message;
    zoneErreur.hidden = false;
    zoneErreur.scrollIntoView({ behavior: "smooth", block: "center" });
  } else {
    zoneErreur.hidden = true;
  }
}

// Retourne le message d'erreur, ou "" si tout est bon.
function verifierChamps(formulaire) {
  // 1. Champs obligatoires remplis
  const obligatoires = formulaire.querySelectorAll("[required]");
  for (const champ of obligatoires) {
    if (champ.value.trim() === "") {
      champ.focus();
      return TEXTES.mes_ateliers_err_obligatoire;
    }
  }

  // 2. Date dans le futur
  const champDate = formulaire.elements["date_evenement"];
  if (new Date(champDate.value) <= new Date()) {
    champDate.focus();
    return TEXTES.mes_ateliers_err_date_passee;
  }

  // 3. Au moins 1 place
  const champPlaces = formulaire.elements["nb_places"];
  if (!Number.isInteger(Number(champPlaces.value)) || Number(champPlaces.value) < 1) {
    champPlaces.focus();
    return TEXTES.mes_ateliers_err_places;
  }

  // 4. Coordonnées : les deux ou aucune, et des nombres valides
  const lat = formulaire.elements["latitude"].value.trim().replace(",", ".");
  const lon = formulaire.elements["longitude"].value.trim().replace(",", ".");
  if (lat !== "" || lon !== "") {
    const latOk = lat !== "" && !isNaN(lat) && Math.abs(Number(lat)) <= 90;
    const lonOk = lon !== "" && !isNaN(lon) && Math.abs(Number(lon)) <= 180;
    if (!latOk || !lonOk) {
      formulaire.elements["latitude"].focus();
      return TEXTES.mes_ateliers_err_coordonnees;
    }
  }

  return "";
}
