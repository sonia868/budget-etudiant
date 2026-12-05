CREATE DATABASE budget CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE budget;

CREATE TABLE utilisateurs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(150) NOT NULL UNIQUE,
  mot_de_passe VARCHAR(255) NOT NULL,
  cree_le DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_utilisateur INT NOT NULL,
  nom VARCHAR(50) NOT NULL,
  type ENUM('revenu','depense') NOT NULL,
  FOREIGN KEY (id_utilisateur) REFERENCES utilisateurs(id) ON DELETE CASCADE
);

CREATE TABLE transactions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_utilisateur INT NOT NULL,
  id_categorie INT NOT NULL,
  montant DECIMAL(10,2) NOT NULL,
  date_operation DATE NOT NULL,
  description VARCHAR(200),
  FOREIGN KEY (id_utilisateur) REFERENCES utilisateurs(id) ON DELETE CASCADE,
  FOREIGN KEY (id_categorie) REFERENCES categories(id)
);