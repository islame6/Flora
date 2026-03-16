-- Ajout des tables pour fonctionnalités e-commerce avancées
USE flora_boutique;

-- Table des catégories
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    description TEXT,
    image VARCHAR(255),
    ordre INT DEFAULT 0,
    actif TINYINT(1) DEFAULT 1
) ENGINE=InnoDB;

-- Table des wishlists
CREATE TABLE IF NOT EXISTS wishlists (
    id INT AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id INT NOT NULL,
    bouquet_id INT NOT NULL,
    date_ajout TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE,
    FOREIGN KEY (bouquet_id) REFERENCES bouquets(id) ON DELETE CASCADE,
    UNIQUE KEY unique_wishlist (utilisateur_id, bouquet_id)
) ENGINE=InnoDB;

-- Table des reviews/avis
CREATE TABLE IF NOT EXISTS reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id INT NOT NULL,
    bouquet_id INT NOT NULL,
    note INT CHECK (note >= 1 AND note <= 5),
    commentaire TEXT,
    titre VARCHAR(200),
    approuve TINYINT(1) DEFAULT 0,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE,
    FOREIGN KEY (bouquet_id) REFERENCES bouquets(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Table des options de livraison
CREATE TABLE IF NOT EXISTS livraison_options (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    description TEXT,
    prix DECIMAL(10,2) NOT NULL,
    delai_livraison VARCHAR(100),
    actif TINYINT(1) DEFAULT 1
) ENGINE=InnoDB;

-- Table des abonnements
CREATE TABLE IF NOT EXISTS abonnements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id INT NOT NULL,
    type ENUM('mensuel', 'bimensuel', 'trimestriel') NOT NULL,
    bouquet_id INT NOT NULL,
    prix DECIMAL(10,2) NOT NULL,
    date_debut DATE NOT NULL,
    date_fin DATE,
    statut ENUM('actif', 'pause', 'termine') DEFAULT 'actif',
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE,
    FOREIGN KEY (bouquet_id) REFERENCES bouquets(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Ajout de catégorie aux bouquets
ALTER TABLE bouquets ADD COLUMN categorie_id INT NULL AFTER description;
ALTER TABLE bouquets ADD FOREIGN KEY (categorie_id) REFERENCES categories(id) ON DELETE SET NULL;

-- Ajout de moyenne des notes aux bouquets
ALTER TABLE bouquets ADD COLUMN moyenne_notes DECIMAL(3,2) DEFAULT 0 AFTER stock;
ALTER TABLE bouquets ADD COLUMN nombre_reviews INT DEFAULT 0 AFTER moyenne_notes;

-- Ajout d'options de livraison aux commandes
ALTER TABLE commandes ADD COLUMN livraison_option_id INT NULL AFTER telephone_contact;
ALTER TABLE commandes ADD COLUMN frais_livraison DECIMAL(10,2) DEFAULT 0 AFTER livraison_option_id;
ALTER TABLE commandes ADD COLUMN livraison_mode VARCHAR(100) DEFAULT 'standard' AFTER frais_livraison;
ALTER TABLE commandes ADD FOREIGN KEY (livraison_option_id) REFERENCES livraison_options(id) ON DELETE SET NULL;

-- Insertion des catégories
INSERT INTO categories (nom, description, image, ordre) VALUES 
('Bouquets Romantiques', 'Parfaits pour déclarer votre amour', 'category-romantic.jpg', 1),
('Bouquets Festifs', 'Idéaux pour célébrations et événements', 'category-celebration.jpg', 2),
('Bouquets Déco', 'Pour embellir votre intérieur', 'category-deco.jpg', 3),
('Coffrets Prestige', 'Compositions premium et raffinées', 'category-premium.jpg', 4);

-- Insertion des options de livraison
INSERT INTO livraison_options (nom, description, prix, delai_livraison) VALUES 
('Livraison Standard', 'Livraison en 24-48h', 5.99, '24-48h'),
('Livraison Express', 'Livraison le jour même', 12.99, 'Aujourd\'hui'),
('Click & Collect', 'Retrait en boutique', 0.00, 'Immédiat'),
('Livraison Week-end', 'Livraison samedi ou dimanche', 8.99, 'Week-end');

-- Mise à jour des bouquets avec catégories
UPDATE bouquets SET categorie_id = 1 WHERE id IN (1, 4); -- Romantiques
UPDATE bouquets SET categorie_id = 2 WHERE id = 2; -- Festifs  
UPDATE bouquets SET categorie_id = 4 WHERE id = 3; -- Prestige
