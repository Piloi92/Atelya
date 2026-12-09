# Pages CGU et Mentions légales — explications

## Les adresses
| Adresse | Qui peut y aller | Rôle |
|---|---|---|
| `index.php?cible=cgu` | tout le monde | affiche la dernière version des CGU |
| `index.php?cible=mentions` | tout le monde | affiche les mentions légales |
| `index.php?cible=cgu&fonction=modifier` | admin | publier une nouvelle version des CGU |
| `index.php?cible=mentions&fonction=modifier` | admin | modifier les mentions légales |

Un client, un artisan ou un visiteur qui ouvre une page `modifier` reçoit une erreur 403.

## Les fichiers (MVC)
- `modeles/cgu.php` : les requêtes SQL sur la table `cgu` (dernière version, liste des versions, ajout).
- `modeles/mentions.php` : les requêtes SQL sur la table `mentions_legales` (lire, modifier, créer si vide).
- `controleurs/cgu.php` et `controleurs/mentions.php` : un `switch` sur `fonction` (`voir` ou `modifier`).
  Ils vérifient le rôle, le jeton CSRF et les champs, puis choisissent la vue.
- `vues/page_legale.php` : une seule vue publique pour les deux pages (fil d'Ariane, titre, date, sommaire, sections).
- `vues/texte_legal.php` : deux petites fonctions d'affichage (`decouperTexteLegal` et `dateEnFrancais`).
- `vues/cgu_admin.php`, `vues/mentions_admin.php` : les formulaires d'administration.
- `vues/admin_menu.php` : le menu FAQ · CGU · Mentions légales, en haut des pages d'admin.
- `vues/aide_texte_legal.php` : le rappel des règles d'écriture sous les zones de texte.

## Pourquoi deux façons de stocker ?
- **CGU** : l'utilisateur les accepte à l'inscription. Il faut savoir quelle version était en ligne.
  Donc chaque publication ajoute **une nouvelle ligne** (numéro de version + date). On n'efface rien.
  La page publique montre la plus récente. Un même numéro ne peut pas être publié deux fois.
- **Mentions légales** : pas besoin d'historique. La table a **une seule ligne**, qu'on modifie.

## Le format du texte
Le texte est rangé en base comme du texte simple. L'admin n'écrit pas de HTML.
- une ligne qui commence par `## ` devient un titre de section (et un lien dans le sommaire) ;
- une ligne qui commence par `- ` devient un élément de liste ;
- toute autre ligne devient un paragraphe.

`decouperTexteLegal()` lit le texte ligne par ligne et range tout dans un tableau de sections.
La vue parcourt ce tableau avec des `foreach`. Tout passe par `htmlspecialchars()` :
si l'admin tape `<b>`, il s'affiche tel quel et n'est pas exécuté (pas de faille XSS).

## Sécurité
- Rôle vérifié avec `$_SESSION["utilisateur"]["role"]` (rangé à la connexion).
- Jeton CSRF `$_SESSION["csrf"]` dans un champ caché, comparé avec `hash_equals()`.
- Requêtes préparées PDO pour toute écriture.

## À compléter
Dans les mentions légales (données de test), les lignes `[à compléter]` : responsable de la publication,
adresse, hébergeur. L'admin peut les remplir depuis la page `mentions&fonction=modifier`.
