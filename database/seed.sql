USE espace_membre;
INSERT INTO formations (nom) VALUES
 ('Développement web'),('Design graphique'),('Data'),('Cybersécurité');

INSERT INTO membres (nom , prenom , email , password , formation_id)
VALUES
('Martin', 'Léa', 'lea.martin@example.com', 'TEMP', 1),
('Bernard', 'Hugo', 'hugo.bernard@example.com', 'TEMP', 1),
('Laurent', 'Emma', 'emma.laurent@example.com', 'TEMP', 2),
('Moreau', 'Lucas', 'lucas.moreau@example.com', 'TEMP', 1),
('Petit', 'Chloé', 'chloe.petit@example.com', 'TEMP', 3),
('Roux', 'Nathan', 'nathan.roux@example.com', 'TEMP', 2);

INSERT INTO connexions (membre_id, connected_at)
VALUES
(1, '2026-12-21 09:05:00'),
(1, '2026-12-22 09:10:00'),
(1, '2026-12-24 14:30:00'),
(2, '2026-12-21 09:12:00'),
(2, '2026-12-23 10:00:00'),
(3, '2026-12-22 08:55:00'),
(5, '2026-12-23 16:20:00'),
(5, '2026-12-24 09:00:00');

SELECT * FROM connexions;

SELECT id, nom, prenom FROM membres;