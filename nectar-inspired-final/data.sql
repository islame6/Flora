CREATE TABLE IF NOT EXISTS commandes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100),
    prenom VARCHAR(100),
    email VARCHAR(150),
    telephone VARCHAR(20),
    adresse TEXT,
    date_livraison DATE,
    produit_type VARCHAR(100),
    description_produit TEXT,
    quantite INT,
    marge_prix VARCHAR(50),
    methode_livraison VARCHAR(50),
    methode_paiement VARCHAR(50),
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);