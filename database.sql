-- ============================================
-- BASE DE DONNÉES : makeup_store
-- ============================================

CREATE DATABASE IF NOT EXISTS makeup_store CHARACTER SET utf8 COLLATE utf8_general_ci;
USE makeup_store;

-- Table des utilisateurs
CREATE TABLE IF NOT EXISTS utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    mot_de_passe VARCHAR(255) NOT NULL,
    telephone VARCHAR(20),
    adresse TEXT,
    role ENUM('client','admin') DEFAULT 'client',
    date_inscription DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Table des catégories
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    description TEXT,
    image VARCHAR(255)
);

-- Table des produits
CREATE TABLE IF NOT EXISTS produits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_categorie INT,
    nom VARCHAR(150) NOT NULL,
    description TEXT,
    prix DECIMAL(10,2) NOT NULL,
    stock INT DEFAULT 0,
    image VARCHAR(255),
    marque VARCHAR(100),
    date_ajout DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_categorie) REFERENCES categories(id) ON DELETE SET NULL
);

-- Table des commandes
CREATE TABLE IF NOT EXISTS commandes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_utilisateur INT NOT NULL,
    date_commande DATETIME DEFAULT CURRENT_TIMESTAMP,
    statut ENUM('en attente','confirmée','expédiée','livrée','annulée') DEFAULT 'en attente',
    total DECIMAL(10,2) NOT NULL,
    adresse_livraison TEXT,
    FOREIGN KEY (id_utilisateur) REFERENCES utilisateurs(id) ON DELETE CASCADE
);

-- Table des détails de commande
CREATE TABLE IF NOT EXISTS commande_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_commande INT NOT NULL,
    id_produit INT NOT NULL,
    quantite INT NOT NULL,
    prix_unitaire DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (id_commande) REFERENCES commandes(id) ON DELETE CASCADE,
    FOREIGN KEY (id_produit) REFERENCES produits(id) ON DELETE CASCADE
);

-- Table du panier (session persistante)
CREATE TABLE IF NOT EXISTS panier (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_utilisateur INT NOT NULL,
    id_produit INT NOT NULL,
    quantite INT DEFAULT 1,
    date_ajout DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_utilisateur) REFERENCES utilisateurs(id) ON DELETE CASCADE,
    FOREIGN KEY (id_produit) REFERENCES produits(id) ON DELETE CASCADE
);

-- ============================================
-- DONNÉES DE TEST
-- ============================================

-- Admin par défaut (mot de passe : admin123)
INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role) VALUES
('Admin', 'Site', 'admin@glam.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Catégories
INSERT INTO categories (nom, description, image) VALUES
('Lèvres', 'Rouges à lèvres, gloss, crayons lèvres', 'levres.jpg'),
('Yeux', 'Mascara, eyeliner, fards à paupières', 'yeux.jpg'),
('Teint', 'Fond de teint, correcteurs, poudres', 'teint.jpg'),
('Soins', 'Crèmes, sérums, masques visage', 'soins.jpg'),
('Accessoires', 'Pinceaux, éponges, trousses', 'accessoires.jpg');

-- Produits
INSERT INTO produits (id_categorie, nom, description, prix, stock, image, marque) VALUES
(1, 'Rouge à lèvres Velvet Rose', 'Rouge à lèvres mat longue tenue, couleur Rose Poudré', 29.90, 50, 'rouge_levres.jpg', 'GlamLux'),
(1, 'Gloss Brillant Nude', 'Gloss hydratant effet volume, teinte nude naturelle', 19.90, 40, 'gloss.jpg', 'BeautyGlow'),
(2, 'Mascara Volume Extrême', 'Mascara volumateur et allongeant, noir intense', 24.90, 60, 'mascara.jpg', 'GlamLux'),
(2, 'Palette Fards Smoky Eyes', 'Palette 12 couleurs pour un regard smoky intense', 39.90, 30, 'palette.jpg', 'ColorPop'),
(3, 'Fond de Teint Lumineux', 'Fond de teint fluide SPF20, couvrance modulable', 34.90, 45, 'fond_teint.jpg', 'GlamLux'),
(3, 'Poudre Bonne Mine', 'Poudre compacte bronzante pour un teint hâlé', 22.90, 35, 'poudre.jpg', 'SunKiss'),
(4, 'Sérum Éclat Vitamine C', 'Sérum anti-taches et illuminateur au vitamine C', 49.90, 25, 'serum.jpg', 'SkinGlow'),
(5, 'Set Pinceaux Pro 12 pièces', 'Set de 12 pinceaux professionnels en poils synthétiques', 44.90, 20, 'pinceaux.jpg', 'MakeupPro');
