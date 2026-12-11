<?php
declare(strict_types=1);

require_once __DIR__ . "/connexion.php";

// Modèle de la gestion des événements (TACHE-32) : uniquement le SQL, jamais de HTML.
// Tables utilisées : evenement, inscription, utilisateur (voir atelya.sql).

// Les types autorisés : les mêmes que l'ENUM de la colonne evenement.type.
const TYPES_EVENEMENT = ["atelier", "exposition", "marche", "autre"];

// Liste des événements à gérer, avec le nombre d'inscrits de chacun.
// Un artisan ne voit que les siens ; un admin ($tous = true) voit ceux de tout le monde.
// LEFT JOIN : on garde aussi les événements qui n'ont encore aucun inscrit (COUNT donne alors 0).
function listeEvenementsGestion(int $idArtisan, bool $tous): array
{
    $sql = "SELECT e.id_evenement, e.titre, e.type, e.date_evenement, e.ville, e.nb_places, e.prix, e.statut,
                   u.prenom, u.nom AS nom_artisan,
                   COUNT(i.id_client) AS nb_inscrits
            FROM evenement e
            JOIN utilisateur u ON u.id_utilisateur = e.id_artisan
            LEFT JOIN inscription i ON i.id_evenement = e.id_evenement
            WHERE (:tous = 1 OR e.id_artisan = :id_artisan)
            GROUP BY e.id_evenement
            ORDER BY e.date_evenement ASC";
    $st = connexion()->prepare($sql);
    $st->execute([":tous" => $tous ? 1 : 0, ":id_artisan" => $idArtisan]);
    return $st->fetchAll(PDO::FETCH_ASSOC);
}

// Un événement par son id, ou null s'il n'existe pas.
function trouverEvenement(int $id): ?array
{
    $st = connexion()->prepare("SELECT id_evenement, id_artisan, titre, type, description, date_evenement,
                                       adresse, ville, latitude, longitude, nb_places, prix, statut
                                FROM evenement WHERE id_evenement = :id");
    $st->execute([":id" => $id]);
    $ligne = $st->fetch(PDO::FETCH_ASSOC);
    return $ligne ?: null;
}

// Nombre d'inscrits à un événement (pour ne pas descendre les places sous ce nombre).
function nombreInscrits(int $idEvenement): int
{
    $st = connexion()->prepare("SELECT COUNT(*) FROM inscription WHERE id_evenement = :id");
    $st->execute([":id" => $idEvenement]);
    return (int) $st->fetchColumn();
}

// Ajoute un événement. $e contient les champs du formulaire déjà vérifiés par le contrôleur.
// Statut "publie" : l'événement apparaît tout de suite (accueil, carte). À changer en "en_attente"
// si l'équipe décide qu'un admin doit valider les événements avant publication.
function ajouterEvenement(int $idArtisan, array $e): void
{
    $st = connexion()->prepare("INSERT INTO evenement
            (id_artisan, titre, type, description, date_evenement, adresse, ville, latitude, longitude, nb_places, prix, statut)
            VALUES (:id_artisan, :titre, :type, :description, :date_evenement, :adresse, :ville, :latitude, :longitude, :nb_places, :prix, 'publie')");
    $st->execute([":id_artisan" => $idArtisan] + parametresEvenement($e));
}

// Modifie un événement (le statut et l'artisan ne changent pas).
function modifierEvenement(int $id, array $e): void
{
    $st = connexion()->prepare("UPDATE evenement
            SET titre = :titre, type = :type, description = :description, date_evenement = :date_evenement,
                adresse = :adresse, ville = :ville, latitude = :latitude, longitude = :longitude,
                nb_places = :nb_places, prix = :prix
            WHERE id_evenement = :id");
    $st->execute([":id" => $id] + parametresEvenement($e));
}

// Supprime un événement. Les inscriptions liées partent aussi toutes seules :
// la clé étrangère inscription_ibfk_2 est en ON DELETE CASCADE (voir atelya.sql).
function supprimerEvenement(int $id): void
{
    $st = connexion()->prepare("DELETE FROM evenement WHERE id_evenement = :id");
    $st->execute([":id" => $id]);
}

// Les personnes inscrites à un événement : JOIN entre inscription et utilisateur.
function listeInscrits(int $idEvenement): array
{
    $st = connexion()->prepare("SELECT u.prenom, u.nom, u.email, u.telephone, i.date_inscription
                                FROM inscription i
                                JOIN utilisateur u ON u.id_utilisateur = i.id_client
                                WHERE i.id_evenement = :id
                                ORDER BY i.date_inscription ASC");
    $st->execute([":id" => $idEvenement]);
    return $st->fetchAll(PDO::FETCH_ASSOC);
}

// Prépare les valeurs communes à l'ajout et à la modification.
// Une description ou des coordonnées vides sont enregistrées comme NULL (colonnes facultatives).
function parametresEvenement(array $e): array
{
    return [
        ":titre"          => $e["titre"],
        ":type"           => $e["type"],
        ":description"    => $e["description"] === "" ? null : $e["description"],
        ":date_evenement" => $e["date_evenement"],
        ":adresse"        => $e["adresse"],
        ":ville"          => $e["ville"],
        ":latitude"       => $e["latitude"] === "" ? null : $e["latitude"],
        ":longitude"      => $e["longitude"] === "" ? null : $e["longitude"],
        ":nb_places"      => (int) $e["nb_places"],
        ":prix"           => $e["prix"],
    ];
}
