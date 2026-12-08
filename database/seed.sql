PRAGMA foreign_keys = ON;

BEGIN TRANSACTION;

-- Password users: Demo123!
INSERT OR IGNORE INTO roles (id, libelle) VALUES
	(1, 'Utilisateur'),
    (2, 'Gestionnaire'),
	(3, 'Administrateur');

INSERT OR IGNORE INTO users (id, nom, prenom, email, password_hash, telephone, id_role) VALUES
	(1, 'Rakoto', 'Camille', 'admin@gmail.com', '$2y$10$LJuOh/JaZUoq0Fg3ledGwuYdAhEwhoKIRFvzi5Zak0u/b6ZLLnjQK', '0600000001', 3),
	(2, 'Rasoa', 'Lea', 'learasoa@gmail.com', '$2y$10$LJuOh/JaZUoq0Fg3ledGwuYdAhEwhoKIRFvzi5Zak0u/b6ZLLnjQK', '0600000002', 2),
	(3, 'Petit', 'Koto', 'petit@gmail.com', '$2y$10$LJuOh/JaZUoq0Fg3ledGwuYdAhEwhoKIRFvzi5Zak0u/b6ZLLnjQK', '0600000003', 1),
	(4, 'John', 'Doe', 'doe@yahoo.com', '$2y$10$LJuOh/JaZUoq0Fg3ledGwuYdAhEwhoKIRFvzi5Zak0u/b6ZLLnjQK', '0600000004', 1);
    

INSERT OR IGNORE INTO customers (id, id_user, addresse) VALUES
	(1, 2, '12 rue des Lilas, 75010 Paris'),
	(2, 3, '8 avenue Victor Hugo, 69002 Lyon');

INSERT OR IGNORE INTO category (id, libelle) VALUES
	(1, 'Stylos'),
	(2, 'Cahiers'),
	(3, 'Accessoires');

INSERT OR IGNORE INTO product (id, nom, description, id_category, prix, stock) VALUES
	(1, 'Stylo bille bleu', 'Stylo a bille, pointe moyenne', 1, 1.50, 120),
	(2, 'Stylo plume classique', 'Stylo plume avec plume en acier', 1, 12.90, 35),
	(3, 'Cahier A4 quadrille', 'Cahier 96 pages, grands carreaux', 2, 3.20, 80),
	(4, 'Carnet de notes', 'Carnet A5 a couverture rigide', 2, 6.75, 45),
	(5, 'Trousse en toile', 'Trousse zipee en coton', 3, 8.00, 25),
	(6, 'Set de surligneurs', 'Ensemble de quatre couleurs', 3, 5.50, 60);

INSERT OR IGNORE INTO orders (id, id_customer) VALUES
	(1, 1),
	(2, 2);

INSERT OR IGNORE INTO status (id, Libelle) VALUES
	(1, 'En attente'),
	(2, 'En preparation'),
	(3, 'Expediee'),
	(4, 'Livree'),
	(5, 'Annulee');

INSERT OR IGNORE INTO order_status (id, id_order, id_status, date_change) VALUES
	(1, 1, 1, '2026-12-01 09:00:00'),
	(2, 1, 2, '2026-12-01 09:15:00'),
	(3, 1, 3, '2026-12-02 14:30:00'),
	(4, 2, 1, '2026-12-03 10:00:00');

INSERT OR IGNORE INTO order_line (id, id_order, id_product, qtt) VALUES
	(1, 1, 1, 4),
	(2, 1, 3, 2),
	(3, 2, 2, 1),
	(4, 2, 5, 1);

COMMIT;
