-- ========================================================
-- Script SQL — TP DevOps S8 SIIA
-- Création de la base de données et de la table tasks
-- ========================================================

CREATE DATABASE IF NOT EXISTS tasks
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE tasks;

CREATE TABLE IF NOT EXISTS tasks (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  title      VARCHAR(255) NOT NULL,
  created_at DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Données de test (optionnel)
INSERT INTO tasks (title) VALUES
  ('Initialiser le dépôt Git'),
  ('Configurer le pipeline CI/CD'),
  ('Écrire les tests unitaires');
