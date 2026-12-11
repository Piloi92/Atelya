# Page Contact — explications

## Les adresses
| Adresse | Qui | Rôle |
|---|---|---|
| `index.php?cible=contact` | tout le monde | formulaire de contact |
| `index.php?cible=contact&fonction=messages` | admin | lire les messages reçus |
| `index.php?cible=contact&fonction=traiter` | admin (POST) | marquer traité / remettre à traiter |
| `index.php?cible=contact&fonction=supprimer` | admin (POST) | supprimer un message |

## Les fichiers (MVC)
- `modeles/contact.php` : les requêtes SQL sur la table `message_contact` (ajouter, lister, compter, changer l'état, supprimer).
- `controleurs/contact.php` : le `switch` sur `fonction`, les vérifications et l'e-mail à l'équipe.
- `vues/contact.php` : le formulaire public. `vues/contact_admin.php` : la liste pour l'admin.
- `js/contact.js` : compteur de caractères et vérification avant l'envoi.
- `css/style.css` : section « Contact ». Les champs réutilisent les classes `auth-` de la connexion.

## Le parcours d'un message
1. Le visiteur remplit le formulaire. Le JavaScript vérifie les champs et affiche les erreurs sous chaque champ.
2. Le PHP refait **toutes** les vérifications (le JavaScript peut être désactivé ou contourné) :
   nom (2 à 100 caractères), e-mail valide (`filter_var`), sujet présent dans la liste `CONTACT_SUJETS`, message (10 à 2000 caractères), case cochée.
3. Si tout est bon : le message est enregistré en base, l'équipe reçoit un e-mail, puis on redirige vers `contact&envoye=1`.
   Cette redirection évite qu'un rafraîchissement de la page renvoie le message une deuxième fois.
4. S'il y a une erreur : la page se réaffiche avec les valeurs déjà tapées et un message sous chaque champ faux.

## Sécurité et anti-spam
- **CSRF** : jeton `$_SESSION["csrf"]` dans un champ caché, comparé avec `hash_equals()`.
- **Champ piège** (`site_web`) : sorti de l'écran, un humain ne le voit pas. Un robot remplit tous les champs :
  si celui-ci est rempli, on fait comme si l'envoi avait marché, mais on n'enregistre rien.
- **Anti-rafale** : l'heure du dernier envoi est rangée en session ; un seul message par minute.
- **Sujet** : seule une valeur de la liste `CONTACT_SUJETS` est acceptée. Ce sont des codes (`compte`, `autre`…) :
  le code est rangé en base, le texte affiché vient de `t("contact_sujet_" . code)`. Ainsi un visiteur anglais
  et un visiteur français envoient la même valeur.
- **E-mail** : l'adresse du visiteur va dans `Reply-To` ; elle est validée par `filter_var()`, donc sans retour à la ligne
  (sinon un pirate pourrait ajouter des en-têtes à l'e-mail).
- Affichage : tout passe par `htmlspecialchars()`. Requêtes préparées PDO.

## E-mail sous XAMPP
Sans serveur mail configuré, `mail()` échoue : ce n'est pas grave, le message est déjà en base
et l'admin le voit dans « Messages de contact ». Pour l'envoi réel, voir la partie sendmail de `EXPLICATIONS_CONNEXION.md`.
