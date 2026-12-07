# Atelya

GitHub pour notre site web Atelya, projet informatique ISEP.

## Installation en local (XAMPP)

1. Cloner le dépôt dans `C:\xampp\htdocs\Atelya`
2. Démarrer Apache et MySQL dans XAMPP
3. Dans phpMyAdmin, créer la base `atelya`, puis importer :
   1. `atelya.sql` (structure)
   2. `donnees_test.sql` (données de démo, **ne pas utiliser en production**)
4. Ouvrir http://localhost/Atelya/

## Organisation du code (MVC)

- `index.php` : routeur, seul point d'entrée (`index.php?cible=...`)
- `modeles/` : uniquement le SQL (requêtes préparées si une donnée vient du visiteur)
- `controleurs/` : lit l'URL et les formulaires, appelle le modèle, choisit la vue
- `vues/` : uniquement l'affichage, `htmlspecialchars` sur tout ce qui est affiché
- `css/style.css` : le seul CSS du site, une section par page

Règles : aucun SQL dans les vues ni les contrôleurs, aucun HTML dans les modèles.

## Ajouter une page

1. `index.php` : ajouter la cible dans `$autorises`
2. `controleurs/<cible>.php` : appelle le modèle et choisit la vue
3. `modeles/<cible>.php` : les requêtes SQL
4. `vues/<cible>.php` : l'affichage
5. Si besoin, ajouter le lien dans `vues/entete.php` ou `vues/pied.php`

## Travailler à plusieurs

- Toujours `git pull` avant de commencer
- `git add -A`, `git commit -m "..."`, `git push` dès qu'une partie marche
- Dans `css/style.css`, chacun écrit dans sa propre section avec /* ===== Section en question ===== */