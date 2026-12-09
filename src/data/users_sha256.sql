-- Comptes en SHA-256 (déterministe) pour permettre le bypass ' OR 1=1 --
-- Préserve ingredients_secrets et commandes.
DELETE FROM users;
DELETE FROM sqlite_sequence WHERE name='users';
INSERT INTO users (nom, prenom, mot_de_passe) VALUES
('Luigi','Esposito','a6c662789578100fb463de50903ce7de4352125fd6913e6ccdfe7ecd6fe6340c'),
('Roland','Bianchi','32496aab74ab3452d2683d1c5f588f42539164ca795c917d788360bdf46812ba'),
('Emilie','Moreau','9a1b72d208f3d3858dcb8a505f27a87c4a7b166f178c1063d61f7e078b9c268b'),
('Eliane','Rossi','237814c93c18be9caba788884a3bddec69e105829e68c16e51ea9f8c90a60607'),
('Carlos','Gomez','b5ad121307b9c486471d1d2e45bbcfa70cf31125e2049c66f658bcf40016c84e'),
('Loane','Petit','b3c9b0c8f1d0df23aac0ac6e57735505a421036be4baa53c7baeddd5d516ba6e');
