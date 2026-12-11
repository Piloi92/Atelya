# Connexion, inscription, mot de passe oublié — explications

## Installation

1. Réimporter `atelya.sql` puis `donnees_test.sql` dans phpMyAdmin (supprimer l'ancienne base `atelya` avant).
   La table `utilisateur` contient maintenant : téléphone, nom de l'atelier, adresse, complément, code postal, pays, SIRET.
   Comptes de test : `admin@test.fr` (admin) et `client@test.fr` (client), mot de passe `Atelya2026!`.
2. Les pages :
   - `index.php?cible=utilisateurs&fonction=connexion`
   - `index.php?cible=utilisateurs&fonction=inscription&role=client` (ou `role=artisan`)
   - `index.php?cible=utilisateurs&fonction=mot_de_passe_oublie`

## Les fichiers

| Fichier | Rôle |
|---|---|
| `controleurs/utilisateurs.php` | Lit les formulaires, vérifie, appelle le modèle, choisit la vue |
| `modeles/utilisateurs.php` | Le SQL : chercher un compte, créer un compte, gérer les liens de réinitialisation |
| `vues/connexion.php`, `inscription.php`, `mot_de_passe_oublie.php`, `reinitialiser_mdp.php` | L'affichage |
| `js/utilisateurs.js` | Confort : bouton Voir, force du mot de passe, vérification avant envoi |
| `css/style.css` | Section « Connexion / Inscription » (classes `auth-…`) + ligne `.compte` dans l'entête |
| `vues/entete.php` | Liens Connexion / Créer un compte, « Bonjour X · Se déconnecter », message de confirmation |
| `index.php` | `"utilisateurs"` ajouté à la liste blanche |
| `controleurs/admin_faq.php`, `controleurs/mentions.php` | Réservés au rôle admin |
| `atelya.sql`, `donnees_test.sql` | Nouvelles colonnes de `utilisateur`, comptes admin et client de test |

## Le parcours d'une connexion

1. Le formulaire est envoyé en POST vers `fonction=connexion`.
2. Le contrôleur vérifie le **jeton** (anti-CSRF), puis qu'il n'y a pas eu **trop d'essais**.
3. Le modèle cherche le compte par e-mail : `utilisateurParEmail()`.
4. `password_verify()` compare le mot de passe tapé avec le mot de passe haché en base.
5. Si c'est bon : `ouvrirSession()` range `id`, `prenom`, `nom`, `role` dans `$_SESSION["utilisateur"]`, puis redirection vers l'accueil.

## Les trois rôles

| Rôle | Comment le compte est créé | Après la connexion | Accès |
|---|---|---|---|
| `client` | Inscription « Je suis client » | Accueil | Site public |
| `artisan` | Inscription « Je suis artisan » (adresse + SIRET obligatoires) | Accueil (en attendant l'espace artisan) | Site public |
| `admin` | Jamais par le site : directement en base | Back office FAQ | `admin_faq`, `mentions` + lien « Administration » dans l'entête |

La connexion est la même page pour tous : c'est la colonne `role` qui fait la différence.
Le rôle est rangé dans `$_SESSION["utilisateur"]["role"]` (fonction `ouvrirSession()`), et `pageDuRole()` choisit la page d'arrivée.

**Pour les autres pages du site** : `$_SESSION["utilisateur"]["role"]` vaut `client`, `artisan` ou `admin`.
Exemple pour protéger une page admin :
```php
if (($_SESSION["utilisateur"]["role"] ?? "") !== "admin") { header("Location: index.php"); exit; }
```

## Les notions de sécurité (à savoir expliquer)

- **Mot de passe haché** : `password_hash()` transforme le mot de passe en une empreinte. On ne peut pas revenir au mot de passe. `password_verify()` refait le calcul pour comparer.
- **Requêtes préparées** : les valeurs du visiteur passent par `:email`, `:nom`… jamais collées dans le SQL. Empêche l'injection SQL.
- **`htmlspecialchars`** : tout texte affiché est échappé. Empêche d'injecter du HTML ou du JavaScript (XSS).
- **Jeton anti-CSRF** : un code au hasard rangé dans la session (`$_SESSION["csrf"]`, le même que le back office FAQ) et caché dans chaque formulaire (champ `csrf`). Un autre site ne le connaît pas, il ne peut donc pas envoyer nos formulaires à la place du visiteur.
- **`session_regenerate_id(true)`** : nouvel identifiant de session à la connexion. Empêche de réutiliser un identifiant volé avant la connexion.
- **Même message d'erreur** (« E-mail ou mot de passe incorrect ») : on ne dit pas si l'e-mail existe.
- **5 essais puis 1 minute d'attente** : ralentit quelqu'un qui essaie des mots de passe au hasard. Limite : le compteur est dans la session, donc un robot qui efface ses cookies peut le contourner. Pour aller plus loin, il faudrait compter les échecs en base.
- **Rôle admin** : impossible à choisir à l'inscription. Tout ce qui n'est pas `artisan` devient `client`.
- **Le JavaScript ne protège rien** : il aide l'utilisateur. Toutes les vérifications sont refaites en PHP.

## Mot de passe oublié

1. L'utilisateur donne son e-mail.
2. Si le compte existe : on crée un **jeton** de 64 caractères au hasard (`random_bytes`).
3. En base (`reinitialisation_mdp`), on garde seulement son **empreinte sha256**, avec une date d'expiration (1 heure).
4. On envoie l'e-mail avec le lien qui contient le jeton.
5. Quand on clique : on recalcule l'empreinte du jeton, on cherche une demande non utilisée et non expirée.
6. Nouveau mot de passe enregistré, la demande est marquée `utilise = 1` : le lien ne sert qu'une fois.

Le message affiché est le même que le compte existe ou non.

### Envoyer de vrais e-mails depuis XAMPP

La fonction `mail()` de PHP a besoin d'un serveur d'envoi. Avec XAMPP (Windows) :

1. `C:\xampp\php\php.ini`, section `[mail function]` :
   ```
   sendmail_path = "\"C:\xampp\sendmail\sendmail.exe\" -t"
   ```
2. `C:\xampp\sendmail\sendmail.ini` (exemple avec Gmail) :
   ```
   smtp_server=smtp.gmail.com
   smtp_port=587
   auth_username=votre.adresse@gmail.com
   auth_password=mot-de-passe-d-application
   force_sender=votre.adresse@gmail.com
   ```
   Le « mot de passe d'application » se crée dans le compte Google (sécurité, validation en deux étapes activée).
3. Redémarrer Apache.

Tant que ce n'est pas configuré, sur `localhost`, la page affiche le lien à l'écran (« Mode test ») pour pouvoir tester. Sur le vrai serveur, ce lien n'apparaît jamais.

Penser à changer `URL_SITE` en haut du contrôleur sur le vrai serveur.

## Traduction FR / EN (toutes mes pages publiques)
- Aucun texte en dur : la vue affiche `<?= htmlspecialchars(t("connexion_h1")) ?>`.
  Les textes français sont dans `lang/fr.php`, bloc « Pages de Gwen ». L'anglais est dans `lang/en.php`.
  Si une clé manque en anglais, `t()` affiche le français.
- Textes avec une valeur dedans : on écrit un mot entre accolades dans la traduction,
  puis on le remplace dans le code : `str_replace("{prenom}", $prenom, t("inscription_message_ok"))`.
- Messages d'erreur : le contrôleur les écrit aussi avec `t()`.
- JavaScript : il ne peut pas appeler `t()` (c'est du PHP). La vue écrit donc les textes utiles dans
  `<script id="textes-js" type="application/json">` (fichier `vues/textes_js.php`) ; le JavaScript les lit
  avec `JSON.parse()` dans la constante `TEXTES`, par exemple `TEXTES.compte_voir`.
- Valeurs rangées en base (pays, sujet du contact) : on garde une valeur fixe (`France`, `compte`) et
  on ne traduit que le texte affiché.

