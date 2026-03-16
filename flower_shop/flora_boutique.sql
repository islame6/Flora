-- Création de la base de données
CREATE DATABASE IF NOT EXISTS flora_boutique CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE flora_boutique;

-- Table des utilisateurs
CREATE TABLE IF NOT EXISTS utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) UNIQUE NOT NULL,
    mot_de_passe VARCHAR(255) NOT NULL,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    telephone VARCHAR(20),
    role ENUM('ROLE_ADMIN', 'ROLE_USER') DEFAULT 'ROLE_USER',
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    actif TINYINT(1) DEFAULT 1
) ENGINE=InnoDB;

-- Table des bouquets
CREATE TABLE IF NOT EXISTS bouquets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(150) NOT NULL,
    description TEXT,
    prix DECIMAL(10,2) NOT NULL,
    image VARCHAR(255),
    stock INT DEFAULT 0,
    actif TINYINT(1) DEFAULT 1,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Table des commandes
CREATE TABLE IF NOT EXISTS commandes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id INT NOT NULL,
    statut ENUM('en_attente', 'confirmee', 'expediee', 'livree', 'annulee') DEFAULT 'en_attente',
    total DECIMAL(10,2) NOT NULL,
    adresse_livraison TEXT NOT NULL,
    telephone_contact VARCHAR(20),
    commentaire TEXT,
    date_commande TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    date_modification TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Table des détails de commande
CREATE TABLE IF NOT EXISTS commandes_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    commande_id INT NOT NULL,
    bouquet_id INT,
    quantite INT NOT NULL,
    prix_unitaire DECIMAL(10,2) NOT NULL,
    sous_total DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (commande_id) REFERENCES commandes(id) ON DELETE CASCADE,
    FOREIGN KEY (bouquet_id) REFERENCES bouquets(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Insertion de l'administrateur par défaut (mot de passe: admin123)
-- Hash généré pour 'admin123' avec PASSWORD_DEFAULT
INSERT INTO utilisateurs (email, mot_de_passe, nom, prenom, role) 
VALUES ('admin@flora.fr', '$2y$10$Q6CUZr.D9E9eUmIO/PZzauyJ4Qw/qVJBIgzNpEpuPfwPeUWjwyEZ2', 'Admin', 'Flora', 'ROLE_ADMIN');

-- Insertion d'un utilisateur de test (mot de passe: user123)
-- Hash généré pour 'user123' avec PASSWORD_DEFAULT
INSERT INTO utilisateurs (email, mot_de_passe, nom, prenom, role) 
VALUES ('user@example.com', '$2y$10$Ha6b5DrUXFIGObNdDVfqUuhQ/rUeZUgXLfkOWAspkhPaASovnvCES', 'Test', 'User', 'ROLE_USER');

-- Insertion de bouquets de démonstration
INSERT INTO bouquets (nom, description, prix, image, stock) VALUES 
('Bouquet Pastel Tendresse', 'Un mélange délicat de roses pâles et de pivoines blanches.', 45.00, 'service-1.jpg', 10),
('Éclat de Printemps', 'Bouquet coloré avec tulipes et jonquilles fraîches.', 35.00, 'service-2.jpg', 15),
('Coffret Prestige Floral', 'Composition premium dans un coffret en velours.', 85.00, 'service-3.jpg', 5),
('Nuage de Coton', 'Fleurs blanches aériennes et gypsophile.', 40.00, 'hero-main.jpg', 8);
