-- Виконувати один раз після schema.sql на порожній базі.
USE webproject_nikolaienko;
START TRANSACTION;
INSERT INTO brands (id,name) VALUES (1,'Nike'),(2,'Adidas'),(3,'New Balance'),(4,'Puma'),(5,'Reebok');
INSERT INTO users (id,name,email,password_hash,role) VALUES
(1,'Admin','admin@example.com','$2y$12$Lvy6iDHjU4L/yU3VFT3K9udbkDd7a806LV2jAfuW5AeCgJG5CLo7q','admin'),
(2,'Nikita','nikita@example.com','$2y$12$cQjVgDKq9gkdxOjuHo6zm.OmtbVP2kt1NsgofWag1q.YLEizP3FAK','user'),
(3,'Test User','user@example.com','$2y$12$vPQUFfWRrx69xeU8XU4wbebEMqKRakb6FSc4Cy5zGXreHJ.cDKG0q','user');
INSERT INTO sneakers (id,brand_id,author_id,name,price,image_url,created_at) VALUES
(1,1,1,'Nike Air Max 90',4200.00,NULL,'2026-11-01 12:00:00'),
(2,1,1,'Nike Dunk Low',3900.00,NULL,'2026-11-02 12:00:00'),
(3,1,1,'Nike Air Force 1',4100.00,NULL,'2026-11-03 12:00:00'),
(4,1,2,'Nike Air Jordan 1',6000.00,NULL,'2026-11-04 12:00:00'),
(5,1,2,'Nike Pegasus 40',4500.00,NULL,'2026-11-05 12:00:00'),
(6,2,1,'Adidas Samba OG',3600.00,NULL,'2026-11-06 12:00:00'),
(7,2,2,'Adidas Gazelle',3400.00,NULL,'2026-11-07 12:00:00'),
(8,2,2,'Adidas Ultraboost',5600.00,NULL,'2026-11-08 12:00:00'),
(9,2,3,'Adidas Campus 00s',3900.00,NULL,'2026-11-09 12:00:00'),
(10,3,1,'New Balance 574',3300.00,NULL,'2026-11-10 12:00:00'),
(11,3,3,'New Balance 990v6',8900.00,NULL,'2026-11-11 12:00:00'),
(12,3,3,'New Balance 530',4100.00,NULL,'2026-11-12 12:00:00'),
(13,4,1,'Puma Suede Classic',2800.00,NULL,'2026-11-13 12:00:00'),
(14,4,2,'Puma RS-X',3700.00,NULL,'2026-11-14 12:00:00'),
(15,4,NULL,'Puma Palermo',3200.00,NULL,'2026-11-15 12:00:00');
INSERT INTO favorites (user_id,sneaker_id) VALUES (2,1),(2,6),(2,10),(3,1),(3,14),(1,4);
COMMIT;
