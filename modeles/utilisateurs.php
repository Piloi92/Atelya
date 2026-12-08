<?php
declare(strict_types=1);

require_once __DIR__ . "/connexion.php";

// Modèle utilisateurs : uniquement du SQL, retourne des tableaux, jamais de HTML.
// Toutes les données viennent du visiteur : requêtes préparées partout.


// ---------- Comptes ----------

// Retourne l'utilisateur qui a cet e-mail, ou false s'il n'existe pas.
function utilisateurParEmail(string $email): array|false
{
    $requete = connexion()->prepare(
        "SELECT id_utilisateur, nom, prenom, email, mot_de_passe, role
         FROM utilisateur
         WHERE email = :email"
    );
    $requete->execute(["email" => $email]);
    return $requete->fetch();
}

// Vrai si un compte utilise déjà cet e-mail.
function emailExiste(string $email): bool
{
    return utilisateurParEmail($email) !== false;
}

// Vrai si un artisan utilise déjà ce numéro SIRET.
function siretExiste(string $siret): bool
{
    $requete = connexion()->prepare("SELECT COUNT(*) FROM utilisateur WHERE siret = :siret");
    $requete->execute(["siret" => $siret]);
    return $requete->fetchColumn() > 0;
}

// Crée un compte et retourne son identifiant.
// $donnees contient les champs du formulaire, déjà vérifiés par le contrôleur.
// Le mot de passe arrive déjà haché (password_hash), jamais en clair.
function creerUtilisateur(array $donnees): int
{
    $requete = connexion()->prepare(
        "INSERT INTO utilisateur
            (nom, prenom, email, telephone, mot_de_passe, role, nom_atelier,
             description_atelier, adresse, complement_adresse, code_postal, ville, pays, siret)
         VALUES
            (:nom, :prenom, :email, :telephone, :mot_de_passe, :role, :nom_atelier,
             :description_atelier, :adresse, :complement_adresse, :code_postal, :ville, :pays, :siret)"
    );
    $requete->execute($donnees);
    return (int) connexion()->lastInsertId();
}

// Remplace le mot de passe d'un utilisateur (déjà haché).
function modifierMotDePasse(int $idUtilisateur, string $motDePasseHache): void
{
    $requete = connexion()->prepare(
        "UPDATE utilisateur SET mot_de_passe = :mdp WHERE id_utilisateur = :id"
    );
    $requete->execute(["mdp" => $motDePasseHache, "id" => $idUtilisateur]);
}


// ---------- Mot de passe oublié (table reinitialisation_mdp) ----------

// Enregistre une demande de réinitialisation, valable 1 heure.
// $jetonHache : l'empreinte du jeton (le jeton en clair part seulement dans l'e-mail).
// L'heure d'expiration est calculée par MySQL (NOW() + 1 heure) : même horloge
// que pour la vérification dans demandeValide().
function creerDemandeReinitialisation(int $idUtilisateur, string $jetonHache): void
{
    $requete = connexion()->prepare(
        "INSERT INTO reinitialisation_mdp (id_utilisateur, jeton, date_expiration)
         VALUES (:id, :jeton, DATE_ADD(NOW(), INTERVAL 1 HOUR))"
    );
    $requete->execute(["id" => $idUtilisateur, "jeton" => $jetonHache]);
}

// Retourne la demande liée à ce jeton si elle est encore valable
// (pas déjà utilisée, pas expirée), sinon false.
function demandeValide(string $jetonHache): array|false
{
    $requete = connexion()->prepare(
        "SELECT id_reinitialisation, id_utilisateur
         FROM reinitialisation_mdp
         WHERE jeton = :jeton
           AND utilise = 0
           AND date_expiration > NOW()"
    );
    $requete->execute(["jeton" => $jetonHache]);
    return $requete->fetch();
}

// Marque la demande comme utilisée : le lien ne marche plus qu'une fois.
function marquerDemandeUtilisee(int $idReinitialisation): void
{
    $requete = connexion()->prepare(
        "UPDATE reinitialisation_mdp SET utilise = 1 WHERE id_reinitialisation = :id"
    );
    $requete->execute(["id" => $idReinitialisation]);
}
