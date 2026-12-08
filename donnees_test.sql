-- Données de test et de démo (NE PAS utiliser en production)
-- À importer dans phpMyAdmin, base « atelya », APRÈS atelya.sql (onglet Importer ou SQL)
-- Mot de passe des comptes artisans de test : artisan123 (stocké haché)

-- FAQ (TACHE-16)
INSERT INTO faq (question, reponse, ordre_affichage) VALUES
  ('Comment réserver un atelier ?', 'Choisissez un atelier, une date, puis réservez votre place depuis la page Ateliers.', 1),
  ('Puis-je annuler ma réservation ?', 'Oui, depuis Mes réservations, jusqu''à 48 h avant l''atelier.', 2),
  ('Comment devenir artisan partenaire ?', 'Contactez-nous via la page Contact en présentant votre savoir-faire.', 3);

-- Mentions légales (TACHE-22) : une seule ligne
INSERT INTO mentions_legales (contenu) VALUES ('Texte provisoire des mentions légales.');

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
