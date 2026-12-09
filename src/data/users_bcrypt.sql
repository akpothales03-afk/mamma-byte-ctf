-- Rehash de tous les comptes en bcrypt (cost 12). Préserve ingredients_secrets & commandes.
DELETE FROM users;
DELETE FROM sqlite_sequence WHERE name='users';
INSERT INTO users (nom, prenom, mot_de_passe) VALUES
('Luigi','Esposito','$2y$12$xqXQik05ImVIOef3EIz3Ju5EczENqFRc3vBvGbJ9RKz.HB.h0t3L.'),
('Roland','Bianchi','$2y$12$PyqQk8ntXqCG5qQR188NrebVodYkCVIVCIfqXA2SAwGFzh7Bb1jN6'),
('Emilie','Moreau','$2y$12$t3B5gaaI/ASU3TnYXzXTZOJ.gcu.7SMDUERuBKVlMmMSqFvAUwm3.'),
('Eliane','Rossi','$2y$12$nRL/e.brjGRMjpObTmouaONpD.KMiyZGjWtq4pJeuE5v1aeXHvXnG'),
('Carlos','Gomez','$2y$12$U3r17f7CWIBLtP6Dt2m.ju8Lldnt2CV8/xYb6k9tBifS0GSqlhE/u'),
('Loane','Petit','$2y$12$VU487pezVMSGRhC0PSKXAe7gt94mm8ZmRuNRsS5O9JvdYt6eXfyQi');
