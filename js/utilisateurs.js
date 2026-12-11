// JavaScript des pages connexion, inscription et nouveau mot de passe.
// Il rend les formulaires plus agréables, mais le PHP revérifie toujours tout :
// sans JavaScript, les pages marchent quand même.

// Textes traduits (FR/EN) écrits par le PHP dans la balise <script id="textes-js"> (vues/textes_js.php).
// TEXTES.compte_voir donne par exemple "Voir" en français et "Show" en anglais.
const TEXTES = lireTextes();

function lireTextes() {
  const bloc = document.getElementById("textes-js");
  return bloc === null ? {} : JSON.parse(bloc.textContent);
}

document.addEventListener("DOMContentLoaded", function () {
  activerBoutonsVoir();
  activerForceMotDePasse();
  activerConfirmation();
  activerChampSiret();
  activerVerificationAvantEnvoi();
});


// ---------- 1. Bouton « Voir » : affiche ou cache le mot de passe ----------
function activerBoutonsVoir() {
  const boutons = document.querySelectorAll(".auth-voir");

  boutons.forEach(function (bouton) {
    const champ = document.getElementById(bouton.getAttribute("aria-controls"));

    bouton.addEventListener("click", function () {
      const estCache = champ.type === "password";
      champ.type = estCache ? "text" : "password";
      bouton.textContent = estCache ? TEXTES.compte_masquer : TEXTES.compte_voir;
      bouton.setAttribute("aria-pressed", estCache ? "true" : "false");
    });
  });
}


// ---------- 2. Force du mot de passe (barre de couleur + texte) ----------
function activerForceMotDePasse() {
  const champ = document.getElementById("mot_de_passe");
  const barre = document.querySelector(".auth-force span");
  const texte = document.getElementById("force-mdp");
  if (!champ || !barre || !texte) return; // pas de barre sur la page de connexion

  champ.addEventListener("input", function () {
    const points = calculerForce(champ.value);
    const niveaux = ["", TEXTES.compte_force_faible, TEXTES.compte_force_faible, TEXTES.compte_force_moyen,
                     TEXTES.compte_force_bon, TEXTES.compte_force_tres_bon];

    barre.style.width = (points * 20) + "%";          // 5 points = 100 %
    barre.dataset.niveau = points;                     // la couleur est gérée dans le CSS
    // "Robustesse : {niveau}" -> on remplace {niveau} par le mot du niveau
    texte.textContent = champ.value === "" ? "" : TEXTES.compte_force.replace("{niveau}", niveaux[points]);
  });
}

// Donne 1 point par règle respectée (0 à 5 points).
function calculerForce(motDePasse) {
  let points = 0;
  if (motDePasse.length >= 12) points++;        // assez long
  if (/[a-z]/.test(motDePasse)) points++;        // contient une minuscule
  if (/[A-Z]/.test(motDePasse)) points++;        // contient une majuscule
  if (/[0-9]/.test(motDePasse)) points++;        // contient un chiffre
  if (/[^a-zA-Z0-9]/.test(motDePasse)) points++; // contient un autre caractère (!, ?, @…)
  return points;
}


// ---------- 3. Confirmation : préviens tout de suite si les deux mots de passe diffèrent ----------
function activerConfirmation() {
  const motDePasse = document.getElementById("mot_de_passe");
  const confirmation = document.getElementById("confirmation");
  if (!motDePasse || !confirmation) return;

  confirmation.addEventListener("input", function () {
    if (confirmation.value !== "" && confirmation.value !== motDePasse.value) {
      afficherErreur(confirmation, TEXTES.compte_err_mdp_differents);
    } else {
      effacerErreur(confirmation);
    }
  });
}


// ---------- 4. SIRET : on ne garde que les chiffres et les espaces ----------
function activerChampSiret() {
  const siret = document.getElementById("siret");
  if (!siret) return;

  siret.addEventListener("input", function () {
    siret.value = siret.value.replace(/[^0-9 ]/g, ""); // supprime lettres et symboles
  });
}


// ---------- 5. Vérification avant l'envoi du formulaire ----------
// Si un champ obligatoire est vide ou mal rempli, on bloque l'envoi
// et on place le curseur sur le premier champ à corriger.
function activerVerificationAvantEnvoi() {
  const formulaires = document.querySelectorAll("#formulaire-inscription, #formulaire-reinitialisation");

  formulaires.forEach(function (formulaire) {
    formulaire.addEventListener("submit", function (evenement) {
      const champsAVerifier = formulaire.querySelectorAll("input[required], select[required]");
      let premierChampFaux = null;

      champsAVerifier.forEach(function (champ) {
        const message = messageErreur(champ, formulaire);
        if (message !== "") {
          afficherErreur(champ, message);
          if (premierChampFaux === null) premierChampFaux = champ;
        } else {
          effacerErreur(champ);
        }
      });

      if (premierChampFaux !== null) {
        evenement.preventDefault(); // on n'envoie pas le formulaire
        premierChampFaux.focus();
      }
    });
  });
}

// Retourne le message d'erreur d'un champ, ou "" s'il est correct.
function messageErreur(champ, formulaire) {
  if (champ.type === "checkbox") {
    return champ.checked ? "" : TEXTES.inscription_err_cgu;
  }
  if (champ.value.trim() === "") {
    return TEXTES.compte_err_obligatoire;
  }
  if (champ.type === "email" && !champ.validity.valid) {
    return TEXTES.compte_err_email;
  }
  if (champ.id === "mot_de_passe" && champ.value.length < champ.minLength) {
    return TEXTES.compte_err_mdp_court.replace("{min}", champ.minLength);
  }
  if (champ.id === "confirmation" && champ.value !== formulaire.querySelector("#mot_de_passe").value) {
    return TEXTES.compte_err_mdp_differents;
  }
  if (champ.id === "siret" && champ.value.replace(/ /g, "").length !== 14) {
    return TEXTES.inscription_err_siret;
  }
  return "";
}


// ---------- Outils : afficher / effacer le message sous un champ ----------
// Le message a l'id "erreur-<nom du champ>", comme ceux écrits par le PHP.

function afficherErreur(champ, message) {
  let paragraphe = document.getElementById("erreur-" + champ.name);

  if (paragraphe === null) {
    paragraphe = document.createElement("p");
    paragraphe.className = "auth-erreur";
    paragraphe.id = "erreur-" + champ.name;
    // Case à cocher : le message va après sa ligne ; sinon après le champ (ou son bloc « Voir »)
    const apres = champ.closest(".auth-case") || champ.closest(".auth-mdp") || champ;
    apres.after(paragraphe);
  }
  paragraphe.textContent = message;
  champ.setAttribute("aria-invalid", "true");
}

function effacerErreur(champ) {
  const paragraphe = document.getElementById("erreur-" + champ.name);
  if (paragraphe !== null) paragraphe.remove();
  champ.removeAttribute("aria-invalid");
}
