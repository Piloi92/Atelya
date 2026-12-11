# Gestion des événements (TACHE-32) – explications

Partie « gestion » de TACHE-32 : un artisan crée, modifie, supprime ses ateliers/événements et voit les inscrits.
Un admin voit et gère les événements de tous les artisans.
Construit sur le même modèle que le back office FAQ (`controleurs/admin_faq.php`) et que l'exemple MVC Avancé du cours.

## Comment y aller

1. Se connecter avec un compte **artisan** (ou admin : `admin@test.fr` / `Atelya2026!`).
2. Cliquer sur **« Mes événements »** dans la barre sous l'en-tête (à côté de « Bonjour … »).
   Adresse directe : `index.php?cible=mes_ateliers`

| Adresse | Ce que ça fait |
|---|---|
| `index.php?cible=mes_ateliers` | Liste de mes événements (inscrits / places, prix, statut, actions) |
| `…&fonction=ajouter` | Formulaire vide |
| `…&fonction=modifier&id=3` | Formulaire déjà rempli avec l'événement 3 |
| `…&fonction=supprimer` | Suppression (uniquement en POST, depuis le bouton) |
| `…&fonction=inscrits&id=3` | Personnes inscrites à l'événement 3 |

## Les fichiers

### Nouveaux fichiers

- **`modeles/mes_ateliers.php`** – tout le SQL, rien d'autre.
  - `listeEvenementsGestion()` : `LEFT JOIN inscription` + `COUNT` + `GROUP BY` pour avoir le nombre d'inscrits de chaque événement
    (LEFT pour garder les événements à 0 inscrit). `JOIN utilisateur` pour le nom de l'artisan.
  - `trouverEvenement()`, `ajouterEvenement()`, `modifierEvenement()`, `supprimerEvenement()` : le CRUD, en requêtes préparées.
  - `listeInscrits()` : `JOIN` entre `inscription` et `utilisateur`.
  - La suppression efface aussi les inscriptions toute seule : la clé étrangère `inscription_ibfk_2` est en `ON DELETE CASCADE`.
- **`controleurs/mes_ateliers.php`** – pas de SQL, pas de HTML.
  1. Vérifie le rôle dans `$_SESSION["utilisateur"]["role"]` (rangé par Gwenaël à la connexion) :
     pas connecté → redirection vers la connexion avec `header()` ; client → erreur 403.
  2. Jeton anti-CSRF `$_SESSION["csrf"]`, le même que le reste du site, vérifié avec `hash_equals()`.
  3. `switch ($fonction)` : liste / ajouter / modifier / supprimer / inscrits.
  4. `evenementAutorise()` : un artisan ne peut toucher **qu'à ses propres** événements
     (sinon il suffirait de changer `id=` dans l'adresse).
  5. `verifierEvenement()` : vérification côté serveur (champs obligatoires, longueurs, type autorisé,
     date valide et dans le futur, places ≥ 1 et pas moins que les inscrits déjà là, prix ≥ 0,
     coordonnées valides). On ne fait jamais confiance au JavaScript seul.
- **`vues/mes_ateliers_liste.php`**, **`vues/mes_ateliers_form.php`**, **`vues/mes_ateliers_inscrits.php`** –
  uniquement l'affichage, `htmlspecialchars` partout, textes via `t()`.
  Le même formulaire sert à ajouter et à modifier (`$modification` vrai ou faux).
- **`js/mes_ateliers.js`** – aide l'utilisateur avant l'envoi : champs obligatoires, date dans le futur,
  places ≥ 1, latitude/longitude ; et `confirm()` avant de supprimer. Textes traduits lus avec `lireTextes()`
  comme dans `js/contact.js`.

### Fichiers partagés modifiés (juste une petite partie)

- **`index.php`** : `"mes_ateliers"` ajouté dans la liste blanche `$autorises`.
- **`lang/fr.php`** : un bloc `// Gestion des ateliers / événements (TACHE-32, Wassima)`, clés `mes_ateliers_…`
  (+ `entete_compte_mes_ateliers`). `en.php` n'est pas touché (Nuance_ s'occupe de l'anglais).
- **`css/style.css`** : section `/* ===== Gestion des ateliers (TACHE-32) ===== */`, juste avant le pied de page.
  Réutilise les classes du back office : `.table-admin`, `.form-admin`, `.succes`, `.erreur`, `.btn-contact`.
- **`vues/entete.php`** : lien « Mes événements » pour les artisans et les admins, dans la barre « Bonjour … ».

## À décider en équipe

- **Statut à la création** : un nouvel événement est enregistré en `publie` (il apparaît tout de suite sur l'accueil
  et la carte). Si on veut qu'un admin valide d'abord, changer `'publie'` en `'en_attente'` dans `ajouterEvenement()`.
- **Coordonnées** : sans latitude/longitude, l'événement n'apparaît pas sur la carte (TACHE-34).
  Pour l'instant l'artisan les copie depuis Google Maps (champs facultatifs).

## Tests faits

Compte non connecté (redirigé), client (403), artisan (ne voit et ne modifie que ses événements, 403 sur ceux des autres),
admin (voit tout) ; ajout, modification, suppression avec inscrits ; date passée, places à 0, jeton CSRF absent,
suppression en GET (400) refusés ; titre avec `<balises>` bien échappé ; accueil et carte toujours OK.
