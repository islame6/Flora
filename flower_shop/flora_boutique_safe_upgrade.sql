-- Script de mise à jour pour Flora Boutique (version safe)
-- Exécute ce script pour éviter les erreurs de colonnes existantes

USE flora_boutique;

-- Créer les tables seulement si elles n'existent pas
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    description TEXT,
    image VARCHAR(255),
    ordre INT DEFAULT 0,
    actif TINYINT(1) DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS wishlists (
    id INT AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id INT NOT NULL,
    bouquet_id INT NOT NULL,
    date_ajout TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE,
    FOREIGN KEY (bouquet_id) REFERENCES bouquets(id) ON DELETE CASCADE,
    UNIQUE KEY unique_wishlist (utilisateur_id, bouquet_id)
) ENGINE=InnoDB;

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

CREATE TABLE IF NOT EXISTS livraison_options (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    description TEXT,
    prix DECIMAL(10,2) NOT NULL,
    delai_livraison VARCHAR(100),
    actif TINYINT(1) DEFAULT 1
) ENGINE=InnoDB;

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

-- Ajouter les colonnes seulement si elles n'existent pas déjà
SET @dbname = 'flora_boutique';
SET @tablename = 'bouquets';
SET @columnname = 'categorie_id';
SET @preparedStatement = (SELECT IF(
  (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE
      (table_schema = @dbname)
      AND (table_name = @tablename)
      AND (column_name = @columnname)
  ) > 0,
  'SELECT 1',
  CONCAT('ALTER TABLE ', @tablename, ' ADD COLUMN ', @columnname, ' INT NULL AFTER description; ADD FOREIGN KEY (', @columnname, ') REFERENCES categories(id) ON DELETE SET NULL')
));
SET @sql = @preparedStatement;
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @columnname = 'moyenne_notes';
SET @preparedStatement = (SELECT IF(
  (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE
      (table_schema = @dbname)
      AND (table_name = @tablename)
      AND (column_name = @columnname)
  ) > 0,
  'SELECT 1',
  CONCAT('ALTER TABLE ', @tablename, ' ADD COLUMN ', @columnname, ' DECIMAL(3,2) DEFAULT 0 AFTER stock')
));
SET @sql = @preparedStatement;
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @columnname = 'nombre_reviews';
SET @preparedStatement = (SELECT IF(
  (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE
      (table_schema = @dbname)
      AND (table_name = @tablename)
      AND (column_name = @columnname)
  ) > 0,
  'SELECT 1',
  CONCAT('ALTER TABLE ', @tablename, ' ADD COLUMN ', @columnname, ' INT DEFAULT 0 AFTER moyenne_notes')
));
SET @sql = @preparedStatement;
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Colonnes pour la table commandes
SET @tablename = 'commandes';
SET @columnname = 'livraison_option_id';
SET @preparedStatement = (SELECT IF(
  (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE
      (table_schema = @dbname)
      AND (table_name = @tablename)
      AND (column_name = @columnname)
  ) > 0,
  'SELECT 1',
  CONCAT('ALTER TABLE ', @tablename, ' ADD COLUMN ', @columnname, ' INT NULL AFTER telephone_contact')
));
SET @sql = @preparedStatement;
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @columnname = 'frais_livraison';
SET @preparedStatement = (SELECT IF(
  (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE
      (table_schema = @dbname)
      AND (table_name = @tablename)
      AND (column_name = @columnname)
  ) > 0,
  'SELECT 1',
  CONCAT('ALTER TABLE ', @tablename, ' ADD COLUMN ', @columnname, ' DECIMAL(10,2) DEFAULT 0 AFTER livraison_option_id')
));
SET @sql = @preparedStatement;
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @columnname = 'livraison_mode';
SET @preparedStatement = (SELECT IF(
  (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE
      (table_schema = @dbname)
      AND (table_name = @tablename)
      AND (column_name = @columnname)
  ) > 0,
  'SELECT 1',
  CONCAT('ALTER TABLE ', @tablename, ' ADD COLUMN ', @columnname, ' VARCHAR(100) DEFAULT \'standard\' AFTER frais_livraison')
));
SET @sql = @preparedStatement;
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Ajouter la foreign key si elle n'existe pas
SET @preparedStatement = (SELECT IF(
  (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE
    WHERE
      (table_schema = @dbname)
      AND (table_name = @tablename)
      AND (column_name = 'livraison_option_id')
      AND (referenced_table_name IS NOT NULL)
  ) > 0,
  'SELECT 1',
  'ALTER TABLE commandes ADD FOREIGN KEY (livraison_option_id) REFERENCES livraison_options(id) ON DELETE SET NULL'
));
SET @sql = @preparedStatement;
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Insérer les données seulement si elles n'existent pas déjà
INSERT IGNORE INTO categories (nom, description, image, ordre) VALUES 
('Bouquets Romantiques', 'Parfaits pour déclarer votre amour', 'category-romantic.jpg', 1),
('Bouquets Festifs', 'Idéaux pour célébrations et événements', 'category-celebration.jpg', 2),
('Bouquets Déco', 'Pour embellir votre intérieur', 'category-deco.jpg', 3),
('Coffrets Prestige', 'Compositions premium et raffinées', 'category-premium.jpg', 4);

INSERT IGNORE INTO livraison_options (nom, description, prix, delai_livraison) VALUES 
('Livraison Standard', 'Livraison en 24-48h', 5.99, '24-48h'),
('Livraison Express', 'Livraison le jour même', 12.99, 'Aujourd\'hui'),
('Click & Collect', 'Retrait en boutique', 0.00, 'Immédiat'),
('Livraison Week-end', 'Livraison samedi ou dimanche', 8.99, 'Week-end');

-- Mise à jour des bouquets avec catégories (seulement si categorie_id est NULL)
UPDATE bouquets SET categorie_id = 1 WHERE categorie_id IS NULL AND id IN (1, 4);
UPDATE bouquets SET categorie_id = 2 WHERE categorie_id IS NULL AND id = 2;
UPDATE bouquets SET categorie_id = 4 WHERE categorie_id IS NULL AND id = 3;
