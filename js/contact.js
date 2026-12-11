// Page Contact : compteur de caractères + vérification avant l'envoi.
// Le PHP refait toutes les vérifications : le JavaScript sert seulement à aider l'utilisateur.

// Textes traduits (FR/EN) écrits par le PHP dans la balise <script id="textes-js"> (vues/textes_js.php).
// TEXTES.contact_err_obligatoire donne le message dans la langue choisie.
const TEXTES = lireTextes();

function lireTextes() {
  const bloc = document.getElementById("textes-js");
  return bloc === null ? {} : JSON.parse(bloc.textContent);
}

document.addEventListener("DOMContentLoaded", function () {
  const formulaire = document.getElementById("formulaire-contact");
  if (formulaire === null) {
    return; // la page affiche le message "envoyé", il n'y a pas de formulaire
  }
  activerCompteur();
  activerVerification(formulaire);
});

// Met à jour le compteur ("12 / 2000 caractères") à chaque frappe.
function activerCompteur() {
  const zone = document.getElementById("message");
  const compteur = document.getElementById("compteur-message");
  const maximum = zone.getAttribute("maxlength");

  zone.addEventListener("input", function () {
    // "{nombre} / {max} caractères" -> on remplace les deux mots entre accolades
    compteur.textContent = TEXTES.contact_compteur.replace("{nombre}", zone.value.length).replace("{max}", maximum);
  });
}

// Bloque l'envoi si un champ obligatoire est vide ou mal rempli, et affiche l'erreur sous le champ.
function activerVerification(formulaire) {
  formulaire.addEventListener("submit", function (evenement) {
    const champs = formulaire.querySelectorAll("input[required], select[required], textarea[required]");
    let premierChampFaux = null;

    champs.forEach(function (champ) {
      const message = trouverErreur(champ);
      if (message === "") {
        effacerErreurContact(champ);
      } else {
        afficherErreurContact(champ, message);
        if (premierChampFaux === null) {
          premierChampFaux = champ;
        }
      }
    });

    if (premierChampFaux !== null) {
      evenement.preventDefault();   // on n'envoie pas le formulaire
      premierChampFaux.focus();     // on place le curseur sur le premier champ à corriger
    }
  });
}

// Renvoie le texte de l'erreur, ou "" si le champ est bon.
function trouverErreur(champ) {
  const valeur = champ.value.trim();

  if (champ.type === "checkbox") {
    return champ.checked ? "" : TEXTES.contact_err_consentement;
  }
  if (valeur === "") {
    return TEXTES.contact_err_obligatoire;
  }
  if (champ.type === "email" && !champ.checkValidity()) {
    return TEXTES.contact_err_email;
  }
  if (champ.id === "message" && valeur.length < 10) {
    return TEXTES.contact_err_message_court.replace("{min}", 10);
  }
  return "";
}

function afficherErreurContact(champ, message) {
  let paragraphe = document.getElementById("erreur-" + champ.name);
  if (paragraphe === null) {
    paragraphe = document.createElement("p");
    paragraphe.id = "erreur-" + champ.name;
    paragraphe.className = "auth-erreur";
    // La case à cocher est dans un bloc avec son étiquette : on met l'erreur après ce bloc
    const apres = champ.type === "checkbox" ? champ.parentElement : champ;
    apres.insertAdjacentElement("afterend", paragraphe);
  }
  paragraphe.textContent = message;
  champ.setAttribute("aria-invalid", "true");
}

function effacerErreurContact(champ) {
  const paragraphe = document.getElementById("erreur-" + champ.name);
  if (paragraphe !== null) {
    paragraphe.remove();
  }
  champ.removeAttribute("aria-invalid");
}
