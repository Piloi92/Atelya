-- Données de test et de démo (NE PAS utiliser en production)
-- À importer dans phpMyAdmin, base « atelya », APRÈS atelya.sql (onglet Importer ou SQL)
-- Mot de passe des comptes artisans de test : artisan123 (stocké haché)

-- FAQ (TACHE-16)
INSERT INTO faq (question, reponse, ordre_affichage) VALUES
  ('Comment réserver un atelier ?', 'Choisissez un atelier, une date, puis réservez votre place depuis la page Ateliers.', 1),
  ('Puis-je annuler ma réservation ?', 'Oui, depuis Mes réservations, jusqu''à 48 h avant l''atelier.', 2),
  ('Comment devenir artisan partenaire ?', 'Contactez-nous via la page Contact en présentant votre savoir-faire.', 3);

-- Mentions légales (TACHE-22) : une seule ligne
-- Format du texte : "## " = titre de section, "- " = élément de liste, autre ligne = paragraphe
INSERT INTO mentions_legales (contenu) VALUES ('## Éditeur du site
Atelya est un projet étudiant réalisé dans le cadre de l''APP Informatique de l''ISEP (Institut supérieur d''électronique de Paris).
Responsable de la publication : [à compléter]
Adresse : [à compléter]
Contact : bonjour@atelya.fr
## Hébergeur
Nom de l''hébergeur : [à compléter]
Adresse : [à compléter]
## Propriété intellectuelle
Les textes, photographies, logos et créations présentés sur Atelya sont protégés par le droit d''auteur. Toute reproduction sans l''accord de leur auteur est interdite.
Les photographies des créations restent la propriété des artisans qui les publient.
## Responsabilité
Les artisans sont responsables des fiches produits et des ateliers qu''ils publient. Atelya vérifie les informations avec soin mais ne peut pas garantir qu''elles sont complètes et toujours à jour.
Atelya n''est pas responsable du contenu des sites externes vers lesquels pointent des liens.
## Données personnelles
Atelya collecte seulement les données utiles au fonctionnement du site :
- nom, prénom, adresse e-mail et mot de passe (stocké chiffré) pour tous les comptes ;
- téléphone, adresse de l''atelier et numéro SIRET pour les comptes artisans.
Ces données ne sont ni vendues ni cédées. Conformément au RGPD, vous pouvez y accéder, les corriger ou demander leur suppression en écrivant à bonjour@atelya.fr.
## Cookies
Le site utilise seulement un cookie de session, nécessaire pour rester connecté et pour retenir la langue choisie. Aucun cookie publicitaire n''est déposé.');

-- Messages de contact (TACHE-23) : un à traiter, un déjà traité
INSERT INTO message_contact (nom, email, sujet, contenu, traite) VALUES
  ('Léa Martin', 'lea.martin@test.fr', 'Événement ou atelier', 'Bonjour, l''atelier céramique du samedi est-il adapté aux débutants ?', 0),
  ('Paul Durand', 'paul.durand@test.fr', 'Mon compte', 'Je n''arrive pas à modifier mon adresse e-mail depuis mon profil.', 1);

-- CGU : chaque publication est une nouvelle ligne (version). La plus récente est affichée.
INSERT INTO cgu (version, contenu) VALUES ('1.0', '## Objet
Atelya met en relation des clients et des artisans pour l''achat d''objets faits main et la réservation d''ateliers. Utiliser le site implique d''accepter les présentes conditions.
## Création et gestion des comptes
Deux types de comptes existent : client et artisan. Les informations fournies à l''inscription doivent être exactes.
Le compte artisan demande en plus le nom de l''atelier, son adresse et un numéro SIRET valide.
Vous êtes responsable de la confidentialité de votre mot de passe. En cas d''oubli, utilisez la page « Mot de passe oublié ».
## Engagements des artisans
- Publier des créations réellement faites main.
- Tenir à jour les prix, les stocks, les dates et le nombre de places des ateliers.
- Prévenir les inscrits et l''équipe Atelya avant d''annuler un atelier déjà réservé.
## Engagements des clients
- Respecter les horaires et les règles de l''atelier réservé.
- Annuler une réservation au moins 48 heures avant l''atelier.
## Règles de bonne conduite
- Rester courtois et bienveillant.
- Ne pas publier les coordonnées privées d''une autre personne.
- Ne jamais partager de mot de passe ni d''informations bancaires dans les messages.
- Signaler tout contenu inapproprié à l''équipe Atelya.
## Modération et suspension
L''équipe Atelya peut retirer un contenu ou suspendre un compte qui ne respecte pas ces conditions.
## Données personnelles
Le traitement de vos données est décrit dans les mentions légales, rubrique « Données personnelles ».
## Modification des conditions
Ces conditions peuvent évoluer. Le numéro de version et la date de mise à jour figurent en haut de cette page. La version en vigueur est celle affichée au moment de votre visite.');

-- Artisans (carte, TACHE-34)
INSERT INTO utilisateur (nom, prenom, email, mot_de_passe, role, description_atelier, ville, latitude, longitude) VALUES
  ('Roussel', 'Camille', 'camille@test.fr', '$2y$10$B/IFzXjXHC0kqQKCueqClueaTJsTODFZyQ2F9DYlDXxVVUYLg1Vs6', 'artisan', 'Céramiste', 'Lyon', 45.764043, 4.835659),
  ('Morel', 'Julien', 'julien@test.fr', '$2y$10$B/IFzXjXHC0kqQKCueqClueaTJsTODFZyQ2F9DYlDXxVVUYLg1Vs6', 'artisan', 'Ébéniste', 'Annecy', 45.899247, 6.129384),
  ('Perrin', 'Jeanne', 'jeanne@test.fr', '$2y$10$B/IFzXjXHC0kqQKCueqClueaTJsTODFZyQ2F9DYlDXxVVUYLg1Vs6', 'artisan', 'Tisserande', 'Paris', 48.856614, 2.352222);

-- Événements (carte, TACHE-34) : l'artisan est retrouvé par son email, quel que soit son id
INSERT INTO evenement (id_artisan, titre, type, description, date_evenement, adresse, ville, latitude, longitude, nb_places, prix, statut) VALUES
  ((SELECT id_utilisateur FROM utilisateur WHERE email = 'camille@test.fr'), 'Les mains dans la terre', 'atelier', 'Initiation au tournage', '2027-01-16 10:00:00', '12 rue Mercière', 'Lyon', 45.762300, 4.831800, 8, 65.00, 'publie'),
  ((SELECT id_utilisateur FROM utilisateur WHERE email = 'jeanne@test.fr'), 'Tisser son premier ouvrage', 'atelier', 'Découverte du tissage', '2027-01-23 14:00:00', '5 rue de Bretagne', 'Paris', 48.863200, 2.361500, 6, 75.00, 'publie'),
  ((SELECT id_utilisateur FROM utilisateur WHERE email = 'julien@test.fr'), 'Marché des créateurs', 'marche', 'Marché d''artisans', '2027-02-06 09:00:00', 'Place Saint-François', 'Annecy', 45.899500, 6.125100, 50, 0.00, 'publie');

-- Produits (accueil, section Sélection)
INSERT INTO produit (id_artisan, nom, description, prix, stock, image, statut) VALUES
  ((SELECT id_utilisateur FROM utilisateur WHERE email = 'camille@test.fr'), 'Bol Aube', 'Bol en grès émaillé', 38.00, 5, NULL, 'publie'),
  ((SELECT id_utilisateur FROM utilisateur WHERE email = 'camille@test.fr'), 'Vase Sillage', 'Vase tourné à la main', 64.00, 3, NULL, 'publie'),
  ((SELECT id_utilisateur FROM utilisateur WHERE email = 'julien@test.fr'), 'Planche Noyer', 'Planche à découper en noyer massif', 52.00, 8, NULL, 'publie'),
  ((SELECT id_utilisateur FROM utilisateur WHERE email = 'jeanne@test.fr'), 'Plaid Lisière', 'Plaid en lin tissé', 95.00, 2, NULL, 'publie');

-- Comptes de test pour la connexion (mot de passe : Atelya2026!)
INSERT INTO utilisateur (nom, prenom, email, telephone, mot_de_passe, role) VALUES
  ('Atelya', 'Admin', 'admin@test.fr', '01 23 45 67 89', '$2y$10$1t19GN7Hl7z1WdqiUSwUUeyhmifeIx1JzZxSBLeixkqisALzETVLa', 'admin'),
  ('Bernard', 'Louise', 'client@test.fr', '06 12 34 56 78', '$2y$10$1t19GN7Hl7z1WdqiUSwUUeyhmifeIx1JzZxSBLeixkqisALzETVLa', 'client');
