-- HOSHI DREAM - LISTO PARA INFINITYFREE
-- Selecciona automaticamente la base de datos asignada.
USE `if0_43590230_db_hoshi`;

-- HOSHI DREAM - BASE DE DATOS COMPLETA
-- Importar este unico archivo desde phpMyAdmin con la base asignada por InfinityFree seleccionada.
-- No contiene CREATE DATABASE ni USE hoshidream: no depende del nombre de la base.
-- Seguro para reimportar: no elimina tablas ni duplica productos con el mismo nombre.
-- Los archivos JSON son configuraciones de la aplicacion, no scripts SQL:
--   imagenes_palabras.json  -> reglas/palabras clave para buscar imagenes.
--   imagenes_productos.json -> mapa nombre de producto -> archivo de imagen.
-- Coloca esos JSON en la ubicacion que tu codigo PHP espera; no se importan en phpMyAdmin.

SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  category VARCHAR(60) NOT NULL,
  description VARCHAR(255) NOT NULL DEFAULT '',
  price DECIMAL(10,2) NOT NULL,
  stock INT NOT NULL DEFAULT 0,
  active TINYINT(1) NOT NULL DEFAULT 1,
  special_offer TINYINT(1) NOT NULL DEFAULT 0,
  emoji VARCHAR(8) NOT NULL DEFAULT '',
  image VARCHAR(255) NULL
);


INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Figura Ai Ohto', 'Figuras', 'TAiTO Coreful Wonder Egg Priority Ai Ohto', 523.50, 15, 1, 0, '', 'daba2e06393b02d4.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Figura Ai Ohto');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Figura Zero Two Pop Up Parade', 'Figuras', 'Pop Up Parade Darling In The Franxx Zero Two L Preordr, 20cm', 3300.30, 6, 1, 0, '', 'c5283fe443ed3b20.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Figura Zero Two Pop Up Parade');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Figura Luffy Gear 5', 'Figuras', 'Estatua de 16 cm con efectos de nube.', 799.65, 14, 1, 1, '', '2456608b5d4f13a7.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Figura Luffy Gear 5');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Figura Naruto meditando', 'Figuras', 'Figura De Anime De Meditación Naruto Uzumaki, 16 Cm', 624.85, 24, 1, 0, '', '2426c84e564b3d0d.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Figura Naruto meditando');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Figura Nezuko Kamado', 'Figuras', 'Figura de colección de 13 cm con base.', 1949.53, 20, 1, 1, '', 'd5ffea2007809d68.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Figura Nezuko Kamado');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Figura Satoru Gojo', 'Figuras', 'Figura de 16.51 cm con manos intercambiables.', 542.04, 34, 1, 0, '', '6d4d951105929e9e.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Figura Satoru Gojo');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Manga Los Diarios De La Boticaria N.6', 'Manga', 'Panini Manga - Los Diarios De La Boticaria N.6', 206.65, 25, 1, 0, '', 'ec809f76e761f585.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Manga Los Diarios De La Boticaria N.6');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Manga Chainsaw Man Vol. 1', 'Manga', 'Edición en español, tomo 1.', 189.00, 18, 1, 1, '', '433f8c8ec7b1e349.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Manga Chainsaw Man Vol. 1');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Manga Death Note', 'Manga', 'Death Note, De Takeshi Obata. Serie Death Note, Vol. 1. Editorial Panini, Tapa Blanda, Edición Black Edition En Español, 2022', 263.46, 25, 1, 0, '', 'a46bf4395c1e76a9.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Manga Death Note');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Manga My Hero Academia Team Up Mission N.3', 'Manga', 'Editorial Panini My Hero Academia Team Up Mission N.3', 143.19, 20, 1, 1, '', 'fc237f9ae43754ec.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Manga My Hero Academia Team Up Mission N.3');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Manga Spy X Family 2', 'Manga', 'Spy X Family 2 Tatsuya Endo (español)', 759.16, 30, 1, 0, '', '8fd25e869e3718b9.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Manga Spy X Family 2');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Manga Tomo-chan is a Girl! Vol. 1', 'Manga', 'Edición en español, tomo 1.', 207.00, 16, 1, 0, '', '331c0563ae74c71a.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Manga Tomo-chan is a Girl! Vol. 1');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Camisa Mieruko Miko', 'Ropa', 'Camisa Anime De Algodón Mieruko Miko Kyoko, Ropa De Verano', 212.95, 26, 1, 0, '', 'cceaa29ee1e6f62a.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Camisa Mieruko Miko');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Hoodie One Piece', 'Ropa', 'Sudadera Hoodie C/ Cierre One Piece Monkey D Luffy', 521.10, 16, 1, 1, '', '31b358d52942cd88.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Hoodie One Piece');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Playera Akatsuki', 'Ropa', 'Playera Akatsuki 2 Naruto Shippuden Pain Itachi Sasori', 343.23, 15, 1, 1, '', 'fec55bd56afd68e3.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Playera Akatsuki');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Playera Gojo Satoru', 'Ropa', 'Playera Jujutsu Kaisen Gojo Anime Manga Otaku Unisex', 249.65, 20, 1, 0, '', 'playera-gojo-satoru.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Playera Gojo Satoru');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Sudadera Totoro', 'Ropa', 'My Neighbor Totoro Cosplay Lujoso Y Cómodo Sudadera L Y', 498.57, 8, 1, 0, '', 'sudadera-totoro-verde.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Sudadera Totoro');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Sudaderas Hunter X Hunter Shizuku Y', 'Ropa', 'Sudaderas Con Cremallera Anime Hunter X Hunter Shizuku Y', 345.96, 22, 1, 1, '', 'ee56c80d35b0687b.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Sudaderas Hunter X Hunter Shizuku Y');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Aretes de Maomao', 'Accesorios', 'Aretes inspirados en Maomao de Los Diarios De La Boticaria, con diseño de anime.', 185.34, 42, 1, 1, '', '1658e7f526e2bfeb.png'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Aretes de Maomao');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Gorra de Pokébola', 'Accesorios', 'Gorra ajustable con bordado de Pokébola.', 249.00, 18, 1, 0, '', 'e9774623e4aa4aa5.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Gorra de Pokébola');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Mochila Totoro', 'Accesorios', 'Mochila de My Neighbor Totoro, ideal para la escuela o el día a día.', 354.35, 10, 1, 1, '', '4cb51fd0f9772df3.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Mochila Totoro');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Pines Metalicos Avatar', 'Accesorios', 'Pines Metalicos Aang Avatar The Last Airbender Set 7 Piezas', 149.24, 24, 1, 1, '', 'c4c980505913c445.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Pines Metalicos Avatar');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Póster Studio Ghibli', 'Accesorios', 'Póster 40x60 cm, papel mate.', 183.64, 30, 1, 0, '', '59a70e9ebeff93e5.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Póster Studio Ghibli');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Taza Luffy', 'Accesorios', 'Taza de One Piece inspirada en Monkey D. Luffy y su sombrero de paja.', 296.26, 25, 1, 1, '', 'f74e65e6bfebf187.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Taza Luffy');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Figura Sasuke Uchiha Susanoo', 'Figuras', 'Figura de 19 cm con efecto de chakra. Serie Naruto Shippuden.', 1619.97, 28, 1, 0, '🎎', 'figura-sasuke-uchiha-susanoo.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Figura Sasuke Uchiha Susanoo');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Figura Inosuke Hashibira', 'Figuras', 'Figura de 15 cm con máscara removible. Serie Demon Slayer.', 2024.49, 29, 1, 0, '🎎', 'figura-inosuke-hashibira.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Figura Inosuke Hashibira');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Figura Itachi Uchiha', 'Figuras', 'Figura de 18 cm con capa Akatsuki. Serie Naruto Shippuden.', 2996.99, 18, 1, 0, '🎎', 'figura-itachi-uchiha.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Figura Itachi Uchiha');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Figura Monkey D. Luffy Sombrero de Paja', 'Figuras', 'Figura de 17 cm en pose de combate. Serie One Piece.', 699.49, 21, 1, 0, '🎎', '91b3d0cdbffbcf5d.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Figura Monkey D. Luffy Sombrero de Paja');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Figura Levi Ackerman', 'Figuras', 'Figura de 17 cm con equipo de maniobras. Serie Shingeki no Kyojin.', 2387.99, 24, 1, 1, '🎎', 'figura-levi-ackerman.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Figura Levi Ackerman');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Figura Megumi Fushiguro', 'Figuras', 'Figura de 18 cm con sombras invocadas. Serie Jujutsu Kaisen.', 1542.49, 14, 1, 0, '🎎', 'figura-megumi-fushiguro.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Figura Megumi Fushiguro');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Figura Vegeta Super Saiyajin', 'Figuras', 'Figura de 18 cm con base de roca. Serie Dragon Ball.', 1385.99, 20, 1, 0, '🎎', 'figura-vegeta-super-saiyajin.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Figura Vegeta Super Saiyajin');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Figura Eren Yeager Titán', 'Figuras', 'Figura de 22 cm con base de escombros. Serie Shingeki no Kyojin.', 2032.67, 27, 1, 1, '🎎', 'figura-eren-yeager-titan.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Figura Eren Yeager Titán');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Figura Nezuko Kamado Base Bambú', 'Figuras', 'Figura de 17 cm con base de bambú. Serie Demon Slayer.', 837.49, 23, 1, 0, '🎎', 'figura-nezuko-kamado-base-bambu.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Figura Nezuko Kamado Base Bambú');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Figura Katsuki Bakugo', 'Figuras', 'Figura de 17 cm con explosiones translúcidas. Serie My Hero Academia.', 3005.99, 20, 1, 0, '🎎', 'figura-katsuki-bakugo.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Figura Katsuki Bakugo');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Figura Sukuna', 'Figuras', 'Figura de 17 cm con base de calaveras. Serie Jujutsu Kaisen.', 671.99, 12, 1, 0, '🎎', 'figura-sukuna.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Figura Sukuna');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Figura Power Chainsaw Man', 'Figuras', 'Figura de 17 cm con base de sangre. Serie Chainsaw Man.', 3091.85, 28, 1, 0, '🎎', 'figura-power-chainsaw-man.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Figura Power Chainsaw Man');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Figura Tanjiro Kamado', 'Figuras', 'Figura de 18 cm con efecto de agua en la espada. Serie Demon Slayer.', 1831.99, 19, 1, 0, '🎎', 'figura-tanjiro-kamado.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Figura Tanjiro Kamado');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Figura Goku Ultra Instinto', 'Figuras', 'Figura articulada de 17 cm con aura plateada. Serie Dragon Ball.', 2664.12, 26, 1, 0, '🎎', 'figura-goku-ultra-instinto.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Figura Goku Ultra Instinto');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Figura Loid Forger', 'Figuras', 'Figura de 18 cm con traje y pistola. Serie Spy x Family.', 1189.99, 4, 1, 1, '🎎', 'figura-loid-forger.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Figura Loid Forger');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Figura Rengoku Kyojuro', 'Figuras', 'Estatua de 20 cm con llamas translúcidas. Serie Demon Slayer.', 2515.32, 21, 1, 0, '🎎', 'figura-rengoku-kyojuro.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Figura Rengoku Kyojuro');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Figura Anya Forger', 'Figuras', 'Figura de 14 cm con expresión de Waku Waku. Serie Spy x Family.', 1766.96, 15, 1, 0, '🎎', 'figura-anya-forger.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Figura Anya Forger');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Figura Zenitsu Agatsuma', 'Figuras', 'Figura de 16 cm en pose de ataque relámpago. Serie Demon Slayer.', 2881.33, 22, 1, 0, '🎎', 'figura-zenitsu-agatsuma.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Figura Zenitsu Agatsuma');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Figura Mikasa Ackerman', 'Figuras', 'Figura de 16 cm con bufanda roja. Serie Shingeki no Kyojin.', 1742.61, 18, 1, 0, '🎎', 'figura-mikasa-ackerman.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Figura Mikasa Ackerman');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Figura Zero Two Uniforme Rojo', 'Figuras', 'Figura de 20 cm con uniforme rojo. Serie Darling in the Franxx.', 2983.99, 11, 1, 0, '🎎', 'c7f75ac83606238e.png'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Figura Zero Two Uniforme Rojo');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Figura Yuji Itadori', 'Figuras', 'Figura de 16 cm en pose de combate. Serie Jujutsu Kaisen.', 2690.49, 24, 1, 0, '🎎', 'figura-yuji-itadori.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Figura Yuji Itadori');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Figura Izuku Midoriya', 'Figuras', 'Figura de 18 cm con efecto Full Cowl. Serie My Hero Academia.', 785.54, 25, 1, 0, '🎎', 'figura-izuku-midoriya.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Figura Izuku Midoriya');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Figura Roronoa Zoro', 'Figuras', 'Figura de 20 cm con tres espadas. Serie One Piece.', 518.03, 25, 1, 0, '🎎', NULL
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Figura Roronoa Zoro');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Figura Kakashi Hatake', 'Figuras', 'Figura de 17 cm con Chidori translúcido. Serie Naruto Shippuden.', 1800.33, 19, 1, 0, '🎎', 'figura-kakashi-hatake.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Figura Kakashi Hatake');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Figura Shoto Todoroki', 'Figuras', 'Figura de 17 cm con hielo y fuego. Serie My Hero Academia.', 3194.99, 20, 1, 0, '🎎', 'figura-shoto-todoroki.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Figura Shoto Todoroki');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Figura Denji Chainsaw Man', 'Figuras', 'Figura de 18 cm con base de sangre. Serie Chainsaw Man.', 1299.00, 12, 1, 0, '🎎', 'figura-denji-chainsaw-man.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Figura Denji Chainsaw Man');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Figura Gaara del Desierto', 'Figuras', 'Figura de 17 cm con arena translúcida. Serie Naruto Shippuden.', 1399.00, 10, 1, 0, '🎎', 'figura-gaara-del-desierto.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Figura Gaara del Desierto');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Figura Genos One Punch Man', 'Figuras', 'Figura de 17 cm con efecto de disparo. Serie One Punch Man.', 699.00, 15, 1, 1, '🎎', 'figura-genos-one-punch-man.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Figura Genos One Punch Man');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Funko Pop Saitama', 'Figuras', 'Funko Pop de Saitama en su caja original. Serie One Punch Man.', 399.00, 14, 1, 0, '🎎', 'funko-pop-saitama.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Funko Pop Saitama');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Figura Maomao Chibi', 'Figuras', 'Figura chibi de Maomao. Serie Los Diarios De La Boticaria.', 389.00, 12, 1, 0, '🎎', 'e2164dabab0c8da7.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Figura Maomao Chibi');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Estatua Satoru Gojo 30 cm', 'Figuras', 'Figura de Gojo con base, acabado mate. Serie Jujutsu Kaisen.', 899.00, 9, 1, 0, '🎎', '8343cdd16e9fd1fe.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Estatua Satoru Gojo 30 cm');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Manga One Piece Vol. 2', 'Manga', 'Eiichiro Oda, tomo 2, Panini.', 189.00, 20, 1, 0, '📙', 'manga-one-piece-vol-2.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Manga One Piece Vol. 2');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Manga Tokyo Ghoul:re Vol. 1', 'Manga', 'Sui Ishida, tomo 1.', 209.00, 18, 1, 0, '📕', 'manga-tokyo-ghoul-re-vol-1.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Manga Tokyo Ghoul:re Vol. 1');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Taza Jujutsu Kaisen', 'Accesorios', 'Taza blanca con diseño de Jujutsu Kaisen.', 229.00, 20, 1, 0, '☕', 'taza-jujutsu-kaisen.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Taza Jujutsu Kaisen');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Llavero Pokémon Acrílico', 'Accesorios', 'Llavero acrílico con diseño Pokémon.', 79.00, 30, 1, 0, '🔑', 'llavero-pokemon-acrilico.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Llavero Pokémon Acrílico');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Poster One Piece Metálico', 'Accesorios', 'Póster de One Piece con acabado metálico.', 249.00, 15, 1, 0, '🖼️', 'poster-one-piece-metalico.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Poster One Piece Metálico');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Manga Bleach Vol. 1', 'Manga', 'Tite Kubo, tomo 1.', 199.00, 20, 1, 0, '📘', 'manga-bleach-vol-1.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Manga Bleach Vol. 1');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Manga Dr. Stone Vol. 1', 'Manga', 'Riichiro Inagaki y Boichi, tomo 1, Panini.', 189.00, 20, 1, 0, '📗', 'manga-dr-stone-vol-1.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Manga Dr. Stone Vol. 1');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Manga Dragon Ball Vol. 1', 'Manga', 'Akira Toriyama, tomo 1.', 189.00, 20, 1, 0, '📙', 'manga-dragon-ball-vol-1.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Manga Dragon Ball Vol. 1');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Manga Fruits Basket Vol. 1', 'Manga', 'Natsuki Takaya, tomo 1.', 199.00, 20, 1, 0, '📕', 'manga-fruits-basket-vol-1.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Manga Fruits Basket Vol. 1');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Manga Haikyu!! Vol. 1', 'Manga', 'Haruichi Furudate, tomo 1.', 189.00, 20, 1, 0, '📘', 'manga-haikyu-vol-1.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Manga Haikyu!! Vol. 1');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Manga Hunter x Hunter Vol. 1', 'Manga', 'Yoshihiro Togashi, tomo 1.', 189.00, 20, 1, 0, '📗', 'manga-hunter-x-hunter-vol-1.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Manga Hunter x Hunter Vol. 1');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Manga Kaiju No. 8 Vol. 1', 'Manga', 'Naoya Matsumoto, tomo 1.', 199.00, 20, 1, 0, '📕', 'manga-kaiju-no-8-vol-1.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Manga Kaiju No. 8 Vol. 1');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Manga Monster Vol. 1', 'Manga', 'Naoki Urasawa, tomo 1, edición Perfect.', 329.00, 20, 1, 0, '📓', 'manga-monster-vol-1.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Manga Monster Vol. 1');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Manga One Punch Man Vol. 1', 'Manga', 'ONE y Yusuke Murata, tomo 1, Panini.', 189.00, 20, 1, 0, '📙', 'manga-one-punch-man-vol-1.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Manga One Punch Man Vol. 1');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Manga Sailor Moon Vol. 1', 'Manga', 'Naoko Takeuchi, tomo 1, Norma Editorial.', 229.00, 20, 1, 0, '📕', 'manga-sailor-moon-vol-1.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Manga Sailor Moon Vol. 1');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Manga Vinland Saga Vol. 1', 'Manga', 'Makoto Yukimura, tomo 1.', 229.00, 20, 1, 0, '📗', 'manga-vinland-saga-vol-1.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Manga Vinland Saga Vol. 1');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Manga Demon Slayer Vol. 1', 'Manga', 'Primer tomo de la historia de Tanjiro, edición en español.', 428.99, 39, 1, 0, '📚', 'manga-demon-slayer-vol-1.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Manga Demon Slayer Vol. 1');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Manga Sakamoto Days Vol. 1', 'Manga', 'Tomo 1 del asesino retirado.', 457.20, 36, 1, 0, '📚', 'manga-sakamoto-days-vol-1.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Manga Sakamoto Days Vol. 1');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Manga Jujutsu Kaisen Vol. 1', 'Manga', 'Tomo 1 con cubierta a color, tapa blanda.', 483.83, 26, 1, 0, '📚', 'manga-jujutsu-kaisen-vol-1.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Manga Jujutsu Kaisen Vol. 1');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Manga Jujutsu Kaisen Vol. 5', 'Manga', 'Tomo 5, edición en español.', 168.37, 40, 1, 0, '📚', 'manga-jujutsu-kaisen-vol-5.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Manga Jujutsu Kaisen Vol. 5');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Manga One Piece Vol. 1', 'Manga', 'Tomo 1 de la edición 3 en 1.', 201.39, 35, 1, 0, '📚', 'manga-one-piece-vol-1.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Manga One Piece Vol. 1');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Manga Frieren Vol. 1', 'Manga', 'Tomo 1 de la maga elfa.', 363.49, 12, 1, 0, '📚', 'manga-frieren-vol-1.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Manga Frieren Vol. 1');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Manga Blue Lock Vol. 1', 'Manga', 'Primer tomo del manga de fútbol.', 499.99, 44, 1, 0, '📚', 'manga-blue-lock-vol-1.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Manga Blue Lock Vol. 1');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Manga Dandadan Vol. 1', 'Manga', 'Tomo 1, edición en español.', 382.49, 19, 1, 1, '📚', 'manga-dandadan-vol-1.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Manga Dandadan Vol. 1');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Manga Spy x Family Vol. 1', 'Manga', 'Tomo 1 de la familia Forger.', 491.22, 39, 1, 0, '📚', 'manga-spy-x-family-vol-1.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Manga Spy x Family Vol. 1');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Manga Slam Dunk Vol. 1', 'Manga', 'Edición Kanzenban en español.', 396.49, 36, 1, 0, '📚', 'manga-slam-dunk-vol-1.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Manga Slam Dunk Vol. 1');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Manga One Piece Vol. 100', 'Manga', 'Tomo especial 100, edición en español.', 154.99, 25, 1, 0, '📚', 'manga-one-piece-vol-100.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Manga One Piece Vol. 100');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Manga Naruto Vol. 1', 'Manga', 'Primer tomo de Naruto, tapa blanda.', 205.99, 34, 1, 1, '📚', 'manga-naruto-vol-1.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Manga Naruto Vol. 1');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Manga Dragon Ball Super Vol. 1', 'Manga', 'Tomo 1 de la nueva saga de Goku.', 165.95, 36, 1, 0, '📚', 'manga-dragon-ball-super-vol-1.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Manga Dragon Ball Super Vol. 1');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Manga Death Note Vol. 2', 'Manga', 'Tomo 2, Black Edition.', 192.49, 16, 1, 0, '📚', 'manga-death-note-vol-2.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Manga Death Note Vol. 2');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Manga My Hero Academia Vol. 1', 'Manga', 'Tomo 1, edición Panini.', 190.36, 28, 1, 0, '📚', 'manga-my-hero-academia-vol-1.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Manga My Hero Academia Vol. 1');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Manga Berserk Vol. 1', 'Manga', 'Edición Deluxe, tapa dura.', 475.99, 11, 1, 0, '📚', 'manga-berserk-vol-1.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Manga Berserk Vol. 1');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Manga Shingeki no Kyojin Vol. 1', 'Manga', 'Tomo 1, edición en español.', 162.40, 20, 1, 0, '📚', 'manga-shingeki-no-kyojin-vol-1.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Manga Shingeki no Kyojin Vol. 1');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Manga Tokyo Ghoul Vol. 1', 'Manga', 'Tomo 1 de la serie de Sui Ishida.', 444.49, 32, 1, 1, '📚', 'manga-tokyo-ghoul-vol-1.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Manga Tokyo Ghoul Vol. 1');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Manga Kaguya-sama Vol. 1', 'Manga', 'Tomo 1 de la comedia romántica.', 360.49, 21, 1, 0, '📚', 'manga-kaguya-sama-vol-1.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Manga Kaguya-sama Vol. 1');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Manga Spy x Family Vol. 5', 'Manga', 'Tomo 5, edición en español.', 342.86, 38, 1, 0, '📚', 'manga-spy-x-family-vol-5.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Manga Spy x Family Vol. 5');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Manga Chainsaw Man Vol. 2', 'Manga', 'Segundo tomo, edición en español.', 471.64, 40, 1, 0, '📚', 'manga-chainsaw-man-vol-2.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Manga Chainsaw Man Vol. 2');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Manga Fullmetal Alchemist Vol. 1', 'Manga', 'Tomo 1 edición Kanzenban.', 249.34, 34, 1, 0, '📚', 'manga-fullmetal-alchemist-vol-1.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Manga Fullmetal Alchemist Vol. 1');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Manga Shingeki no Kyojin Vol. 34', 'Manga', 'Tomo final con páginas especiales.', 423.22, 25, 1, 0, '📚', 'manga-shingeki-no-kyojin-vol-34.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Manga Shingeki no Kyojin Vol. 34');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Manga Vagabond Vol. 1', 'Manga', 'Edición 3 en 1 de Takehiko Inoue.', 494.47, 9, 1, 1, '📚', 'manga-vagabond-vol-1.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Manga Vagabond Vol. 1');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Manga Kimetsu Guía Oficial', 'Manga', 'Guía oficial de personajes con ilustraciones.', 318.70, 9, 1, 1, '📚', 'manga-kimetsu-guia-oficial.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Manga Kimetsu Guía Oficial');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Playera Eren Yeager', 'Ropa', 'Playera unisex estampada.', 691.20, 17, 1, 0, '👕', 'playera-eren-yeager.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Playera Eren Yeager');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Playera Vegeta Orgullo', 'Ropa', 'Playera de algodón, estampado frontal.', 292.99, 35, 1, 0, '👕', 'playera-vegeta-orgullo.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Playera Vegeta Orgullo');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Hoodie Akatsuki Nubes Rojas', 'Ropa', 'Sudadera con capucha negra con nubes rojas.', 753.49, 16, 1, 1, '👕', 'hoodie-akatsuki-nubes-rojas.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Hoodie Akatsuki Nubes Rojas');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Playera Deku Plus Ultra', 'Ropa', 'Playera con frase Plus Ultra.', 282.49, 40, 1, 0, '👕', 'playera-deku-plus-ultra.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Playera Deku Plus Ultra');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Playera Levi Ackerman', 'Ropa', 'Playera con emblema de la Legión de Reconocimiento.', 708.39, 27, 1, 0, '👕', 'playera-levi-ackerman.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Playera Levi Ackerman');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Playera Naruto Hokage', 'Ropa', 'Playera de algodón con estampado del Séptimo Hokage.', 653.39, 39, 1, 0, '👕', 'playera-naruto-hokage.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Playera Naruto Hokage');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Hoodie Jujutsu Kaisen Escuela', 'Ropa', 'Sudadera con uniforme de la escuela de Tokio.', 374.99, 10, 1, 0, '👕', 'hoodie-jujutsu-kaisen-escuela.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Hoodie Jujutsu Kaisen Escuela');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Chamarra Bomber One Piece', 'Ropa', 'Chamarra bomber con Jolly Roger bordado.', 246.99, 7, 1, 0, '👕', 'chamarra-bomber-one-piece.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Chamarra Bomber One Piece');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Playera Anya Forger', 'Ropa', 'Playera con la cara de Anya, tallas S a XL.', 355.48, 19, 1, 0, '👕', 'playera-anya-forger.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Playera Anya Forger');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Calcetas Pokémon Set 3', 'Ropa', 'Set de tres pares con diseños variados.', 735.00, 30, 1, 0, '👕', 'calcetas-pokemon-set-3.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Calcetas Pokémon Set 3');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Playera Sasuke Uchiha', 'Ropa', 'Playera unisex con símbolo del clan Uchiha.', 579.99, 17, 1, 0, '👕', NULL
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Playera Sasuke Uchiha');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Playera Nezuko Chan', 'Ropa', 'Playera con estampado de Nezuko y caja de bambú.', 452.30, 39, 1, 0, '👕', NULL
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Playera Nezuko Chan');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Hoodie Demon Slayer Haori', 'Ropa', 'Sudadera inspirada en el haori de Tanjiro.', 399.99, 17, 1, 0, '👕', 'hoodie-demon-slayer-haori.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Hoodie Demon Slayer Haori');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Playera Goku Kamehameha', 'Ropa', 'Playera negra con estampado a color.', 434.49, 11, 1, 0, '👕', 'playera-goku-kamehameha.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Playera Goku Kamehameha');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Pijama Kirby', 'Ropa', 'Pijama de algodón con estampado de Kirby.', 260.47, 29, 1, 0, '👕', 'pijama-kirby.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Pijama Kirby');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Bufanda Konoha', 'Ropa', 'Bufanda tejida con símbolo de Konoha.', 224.00, 33, 1, 0, '👕', 'bufanda-konoha.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Bufanda Konoha');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Playera Tanjiro Respiración de Agua', 'Ropa', 'Playera de algodón con efecto de agua.', 671.53, 19, 1, 0, '👕', 'playera-tanjiro-respiracion-de-agua.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Playera Tanjiro Respiración de Agua');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Disfraz Cosplay Kimetsu Uniforme', 'Ropa', 'Uniforme de cazador para cosplay, tallas S a L.', 384.99, 13, 1, 0, '👕', 'disfraz-cosplay-kimetsu-uniforme.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Disfraz Cosplay Kimetsu Uniforme');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Hoodie Dragon Ball Capsule Corp', 'Ropa', 'Sudadera con logo de Capsule Corp.', 723.90, 22, 1, 0, '👕', 'hoodie-dragon-ball-capsule-corp.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Hoodie Dragon Ball Capsule Corp');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Chamarra Varsity My Hero Academia', 'Ropa', 'Chamarra estilo universitario U.A.', 520.99, 28, 1, 0, '👕', 'chamarra-varsity-my-hero-academia.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Chamarra Varsity My Hero Academia');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Playera Zoro Tres Espadas', 'Ropa', 'Playera unisex con diseño de Roronoa Zoro.', 435.29, 35, 1, 1, '👕', 'playera-zoro-tres-espadas.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Playera Zoro Tres Espadas');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Playera Pochita', 'Ropa', 'Playera de Chainsaw Man con Pochita.', 585.48, 14, 1, 1, '👕', 'playera-pochita.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Playera Pochita');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Sudadera Studio Ghibli Totoro', 'Ropa', 'Sudadera suave con bordado de Totoro.', 558.99, 8, 1, 0, '👕', 'sudadera-studio-ghibli-totoro.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Sudadera Studio Ghibli Totoro');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Pijama Pikachu', 'Ropa', 'Pijama de dos piezas de felpa.', 316.99, 35, 1, 0, '👕', 'pijama-pikachu.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Pijama Pikachu');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Hoodie Attack on Titan Legión', 'Ropa', 'Sudadera con alas de la libertad.', 343.99, 10, 1, 1, '👕', 'hoodie-attack-on-titan-legion.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Hoodie Attack on Titan Legión');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Peluche Totoro 30 cm', 'Accesorios', 'Peluche suave de 30 cm.', 325.99, 11, 1, 0, '🎒', 'peluche-totoro-30-cm.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Peluche Totoro 30 cm');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Mochila Pokémon Pokébola', 'Accesorios', 'Mochila escolar con compartimento para laptop.', 174.30, 52, 1, 0, '🎒', 'mochila-pokemon-pokebola.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Mochila Pokémon Pokébola');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Mousepad XL Hatsune Miku', 'Accesorios', 'Mousepad de 80x30 cm antiderrapante.', 312.85, 60, 1, 1, '🎒', 'mousepad-xl-hatsune-miku.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Mousepad XL Hatsune Miku');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Taza Gojo Satoru', 'Accesorios', 'Taza de 330 ml con diseño de Gojo.', 69.99, 55, 1, 0, '🎒', 'taza-gojo-satoru.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Taza Gojo Satoru');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Taza Naruto Ramen', 'Accesorios', 'Taza cerámica de 350 ml.', 105.49, 36, 1, 0, '🎒', 'taza-naruto-ramen.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Taza Naruto Ramen');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Taza Pikachu Térmica', 'Accesorios', 'Taza que cambia de color con calor.', 211.49, 24, 1, 0, '🎒', 'taza-pikachu-termica.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Taza Pikachu Térmica');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Mochila My Hero Academia', 'Accesorios', 'Mochila resistente con estampado U.A.', 370.36, 57, 1, 0, '🎒', 'mochila-my-hero-academia.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Mochila My Hero Academia');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Llavero Naruto Konoha', 'Accesorios', 'Llavero con banda ninja.', 103.99, 12, 1, 1, '🎒', 'llavero-naruto-konoha.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Llavero Naruto Konoha');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Gorra Naruto Hoja', 'Accesorios', 'Gorra ajustable con bordado de Konoha.', 411.49, 60, 1, 0, '🎒', 'gorra-naruto-hoja.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Gorra Naruto Hoja');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Poster Attack on Titan', 'Accesorios', 'Póster 40x60 cm en papel mate.', 355.15, 31, 1, 0, '🎒', 'poster-attack-on-titan.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Poster Attack on Titan');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Mochila Naruto Akatsuki', 'Accesorios', 'Mochila con bolsa frontal y cierres reforzados.', 147.41, 13, 1, 0, '🎒', 'mochila-naruto-akatsuki.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Mochila Naruto Akatsuki');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Mousepad XL Tokyo Ghoul', 'Accesorios', 'Mousepad extendido con base de goma.', 167.49, 44, 1, 0, '🎒', 'mousepad-xl-tokyo-ghoul.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Mousepad XL Tokyo Ghoul');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Llavero Luffy Sombrero de Paja', 'Accesorios', 'Llavero metálico con sombrero esmaltado.', 261.99, 56, 1, 0, '🎒', 'llavero-luffy-sombrero-de-paja.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Llavero Luffy Sombrero de Paja');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Gorra One Piece Jolly Roger', 'Accesorios', 'Gorra negra con bordado en relieve.', 183.73, 22, 1, 0, '🎒', 'gorra-one-piece-jolly-roger.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Gorra One Piece Jolly Roger');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Poster Dragon Ball Z', 'Accesorios', 'Póster 40x60 cm en papel mate.', 65.99, 44, 1, 0, '🎒', 'poster-dragon-ball-z.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Poster Dragon Ball Z');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Cartera Zelda Hylian', 'Accesorios', 'Cartera tipo billetera con escudo Hyrule.', 381.99, 32, 1, 0, '🎒', 'cartera-zelda-hylian.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Cartera Zelda Hylian');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Llavero Tanjiro Pendiente', 'Accesorios', 'Llavero con pendiente hanafuda.', 292.99, 51, 1, 0, '🎒', 'llavero-tanjiro-pendiente.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Llavero Tanjiro Pendiente');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Poster Demon Slayer Pilares', 'Accesorios', 'Póster 40x60 cm con los nueve pilares.', 259.07, 51, 1, 0, '🎒', 'poster-demon-slayer-pilares.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Poster Demon Slayer Pilares');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Pines Pokémon Set 5', 'Accesorios', 'Set de cinco pines esmaltados.', 224.49, 40, 1, 0, '🎒', 'pines-pokemon-set-5.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Pines Pokémon Set 5');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Taza Totoro', 'Accesorios', 'Taza de cerámica con asa en forma de hoja.', 202.87, 26, 1, 0, '🎒', 'taza-totoro.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Taza Totoro');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Peluche Pikachu 25 cm', 'Accesorios', 'Peluche oficial de 25 cm.', 310.42, 29, 1, 0, '🎒', NULL
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Peluche Pikachu 25 cm');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Cuaderno Studio Ghibli', 'Accesorios', 'Cuaderno de 100 hojas con tapa dura.', 197.01, 43, 1, 0, '🎒', 'cuaderno-studio-ghibli.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Cuaderno Studio Ghibli');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Llavero Pikachu Acrílico', 'Accesorios', 'Llavero acrílico de doble cara, 6 cm.', 270.99, 11, 1, 0, '🎒', 'llavero-pikachu-acrilico.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Llavero Pikachu Acrílico');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Pines Demon Slayer Set 6', 'Accesorios', 'Set de seis pines de los pilares.', 172.39, 20, 1, 0, '🎒', 'pines-demon-slayer-set-6.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Pines Demon Slayer Set 6');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Camisa Sailor Moon', 'Ropa', 'Camisa negra con Sailor Moon sobre fondo estrellado.', 389.00, 18, 1, 0, '', 'camisa-sailor-moon.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Camisa Sailor Moon');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Hoodie Pokémon Pokébola', 'Ropa', 'Sudadera con capucha y diseño de Pokébola rojo y blanco.', 649.00, 12, 1, 0, '', 'hoodie-pokemon-pokebola.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Hoodie Pokémon Pokébola');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Playera Death Note', 'Ropa', 'Playera negra con Ryuk y su manzana.', 329.00, 25, 1, 0, '', 'playera-death-note.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Playera Death Note');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Playera Gon Freecss', 'Ropa', 'Playera de Hunter x Hunter con Gon y el símbolo de la Asociación.', 349.00, 22, 1, 0, '', 'playera-gon-freecss.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Playera Gon Freecss');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Playera Kiki Entregas a Domicilio', 'Ropa', 'Playera azul de Studio Ghibli con Kiki y Jiji.', 359.00, 20, 1, 0, '', 'playera-kiki.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Playera Kiki Entregas a Domicilio');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Calcetas Sailor Moon Kawaii', 'Ropa', 'Set de 5 pares de calcetas con las guerreras Sailor chibi.', 299.00, 30, 1, 0, '', 'calcetas-sailor-moon-kawaii.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Calcetas Sailor Moon Kawaii');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Playera Capsule Corp', 'Ropa', 'Playera negra con el logo de Capsule Corp de Dragon Ball.', 319.00, 24, 1, 0, '', 'playera-capsule-corp.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Playera Capsule Corp');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Chamarra Bomber Akatsuki', 'Ropa', 'Chamarra bomber con nubes rojas de Akatsuki.', 799.00, 9, 1, 0, '', 'chamarra-bomber-akatsuki.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Chamarra Bomber Akatsuki');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Hoodie Tanjiro Kamado', 'Ropa', 'Sudadera negra con Tanjiro y mangas a cuadros verdes.', 579.00, 16, 1, 0, '', 'hoodie-tanjiro-kamado.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Hoodie Tanjiro Kamado');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Hoodie Kaneki Tokyo Ghoul', 'Ropa', 'Sudadera oversize con Kaneki y kanji en las mangas.', 569.00, 14, 1, 0, '', 'hoodie-kaneki-tokyo-ghoul.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Hoodie Kaneki Tokyo Ghoul');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Pijama Gengar', 'Ropa', 'Pijama kigurumi de Gengar para adulto.', 689.00, 10, 1, 0, '', 'pijama-gengar.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Pijama Gengar');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Playera Bleach Ichigo', 'Ropa', 'Playera negra con Ichigo Kurosaki y su máscara hollow.', 339.00, 21, 1, 0, '', 'playera-bleach-ichigo.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Playera Bleach Ichigo');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Playera Cowboy Bebop', 'Ropa', 'Playera gris desgastada de Cowboy Bebop con Faye Valentine.', 369.00, 17, 1, 0, '', 'playera-cowboy-bebop.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Playera Cowboy Bebop');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Playera Haikyu Hinata', 'Ropa', 'Playera negra y naranja con el uniforme de Karasuno, número 10.', 329.00, 23, 1, 0, '', 'playera-haikyu-hinata.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Playera Haikyu Hinata');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Playera Pikachu', 'Ropa', 'Playera amarilla con la cara de Pikachu guiñando.', 299.00, 35, 1, 0, '', 'playera-pikachu.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Playera Pikachu');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Sudadera Bachira Blue Lock', 'Ropa', 'Sudadera negra con Bachira de Blue Lock y texto en las mangas.', 529.00, 13, 1, 0, '', 'sudadera-bachira-blue-lock.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Sudadera Bachira Blue Lock');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Sudadera NERV Evangelion', 'Ropa', 'Sudadera negra con el emblema de NERV de Evangelion.', 559.00, 11, 1, 0, '', 'sudadera-nerv-evangelion.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Sudadera NERV Evangelion');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Sudadera Sukuna Jujutsu Kaisen', 'Ropa', 'Sudadera oversize negra con Sukuna.', 579.00, 12, 1, 0, '', 'sudadera-sukuna.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Sudadera Sukuna Jujutsu Kaisen');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Sudadera U.A. Todoroki', 'Ropa', 'Sudadera de U.A. High en azul, rojo y gris, My Hero Academia.', 619.00, 10, 1, 0, '', 'sudadera-ua-todoroki.jpg'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Sudadera U.A. Todoroki');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Figura Eren Jaeger', 'Figuras', 'Figura de colección de Attack on Titan, 20 cm con base.', 1798.47, 36, 1, 0, '', 'af458b0148446f35.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Figura Eren Jaeger');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Figura Kyojuro Rengoku', 'Figuras', 'Figura de colección de Demon Slayer, 22 cm con base.', 528.54, 26, 1, 1, '', '3b80cc19423aaf36.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Figura Kyojuro Rengoku');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Figura Sasuke Uchiha', 'Figuras', 'Figura de colección de Naruto Shippuden, 15 cm con base.', 1798.66, 23, 1, 0, '', '3d105a280d882eb2.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Figura Sasuke Uchiha');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Figura Saitama', 'Figuras', 'Figura de colección de One Punch Man, 20 cm con base.', 528.73, 37, 1, 0, '', 'ace56346f3beac03.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Figura Saitama');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Figura Genos', 'Figuras', 'Figura de colección de One Punch Man, 22 cm con base.', 1498.75, 38, 1, 0, '', 'de2b5534053624da.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Figura Genos');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Figura Izuku Midoriya (Deku)', 'Figuras', 'Figura de colección de My Hero Academia, 18 cm con base.', 1298.64, 35, 1, 0, '', '412d8bbe4a19888c.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Figura Izuku Midoriya (Deku)');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Figura Ryomen Sukuna', 'Figuras', 'Figura de colección de Jujutsu Kaisen, 20 cm con base.', 798.46, 12, 1, 1, '', '74c6049ac904682c.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Figura Ryomen Sukuna');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Figura Power', 'Figuras', 'Figura de colección de Chainsaw Man, 22 cm con base.', 1798.56, 35, 1, 0, '', '484bf6f9884b470d.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Figura Power');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Manga Attack on Titan Vol. 1', 'Manga', 'Attack on Titan tomo 1, de Hajime Isayama. Edición en español.', 179.50, 36, 1, 0, '', '239cdd8045f86c0a.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Manga Attack on Titan Vol. 1');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Manga Kaguya-sama: Love Is War Vol. 1', 'Manga', 'Kaguya-sama: Love Is War tomo 1, de Aka Akasaka. Edición en español.', 179.00, 7, 1, 0, '', '391f3102ee6b925d.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Manga Kaguya-sama: Love Is War Vol. 1');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Manga Sousou no Frieren Vol. 1', 'Manga', 'Sousou no Frieren tomo 1, de Kanehito Yamada. Edición en español.', 189.00, 31, 1, 0, '', 'b023634846ab92ec.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Manga Sousou no Frieren Vol. 1');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Llavero Pokébola', 'Accesorios', 'Llavero metálico con forma de Pokébola.', 79.00, 38, 1, 0, '', '2efe058ff92c79bb.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Llavero Pokébola');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Taza Pikachu', 'Accesorios', 'Taza de cerámica de 350 ml con Pikachu.', 199.50, 22, 1, 0, '', 'be0f947687067853.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Taza Pikachu');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Póster Attack on Titan', 'Accesorios', 'Póster 40x60 cm, papel mate.', 179.50, 39, 1, 0, '', '84012df164b52396.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Póster Attack on Titan');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Póster Demon Slayer', 'Accesorios', 'Póster 40x60 cm, papel mate.', 179.50, 10, 1, 0, '', '6b274b31144d3b91.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Póster Demon Slayer');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Mousepad XL Dragon Ball', 'Accesorios', 'Mousepad extendido 80x30 cm antiderrapante.', 299.50, 24, 1, 1, '', 'efe076f63b67aa88.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Mousepad XL Dragon Ball');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Collar Sailor Moon', 'Accesorios', 'Collar con dije de broche lunar.', 149.00, 27, 1, 0, '', '8d5a786ab02dc13c.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Collar Sailor Moon');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Banda Ninja Konoha', 'Accesorios', 'Banda de tela con placa metálica de Konoha.', 169.00, 21, 1, 0, '', '3ebccf0dcb910fc0.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Banda Ninja Konoha');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Cartera Pokémon', 'Accesorios', 'Cartera de PU con diseño de Pokémon.', 219.50, 36, 1, 0, '', 'bc9c92a950a4b0c5.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Cartera Pokémon');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Termo Gojo Satoru', 'Accesorios', 'Termo de acero inoxidable de 500 ml.', 329.50, 23, 1, 1, '', 'a94a4bc5f6edc266.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Termo Gojo Satoru');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Lámpara LED Totoro', 'Accesorios', 'Lámpara de noche con luz cálida y USB.', 349.50, 16, 1, 0, '', 'c9ff87bd60eef6b6.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Lámpara LED Totoro');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Funda para celular Anime', 'Accesorios', 'Funda de TPU con diseño de anime.', 159.50, 38, 1, 0, '', 'fb9c8dc7137f8951.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Funda para celular Anime');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Pin Esfera del Dragón', 'Accesorios', 'Pin esmaltado de la esfera de cuatro estrellas.', 69.50, 33, 1, 0, '', 'b9dd3f097c90e340.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Pin Esfera del Dragón');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Set de Stickers Anime', 'Accesorios', 'Set de 50 stickers resistentes al agua.', 99.00, 38, 1, 1, '', '4ed44ea7344bf053.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Set de Stickers Anime');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Libreta Death Note', 'Accesorios', 'Libreta de 80 hojas con diseño de Death Note.', 139.99, 22, 1, 0, '', '6a42767f16191605.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Libreta Death Note');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Lentes Gojo Satoru', 'Accesorios', 'Lentes oscuros estilo Gojo, para cosplay.', 149.00, 18, 1, 0, '', 'e817fed9a90f1174.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Lentes Gojo Satoru');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Gorra Jujutsu Kaisen', 'Accesorios', 'Gorra ajustable bordada de Jujutsu Kaisen.', 249.00, 5, 1, 0, '', '9c0075c759739396.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Gorra Jujutsu Kaisen');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Mochila Demon Slayer', 'Accesorios', 'Mochila escolar con patrón de Demon Slayer.', 429.00, 34, 1, 1, '', 'ae857e5ad2b854c1.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Mochila Demon Slayer');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Bolsa Tote Studio Ghibli', 'Accesorios', 'Bolsa de tela con estampado de Ghibli.', 169.99, 26, 1, 0, '', '53703d12d5ffe916.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Bolsa Tote Studio Ghibli');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Peluche Pikachu 30 cm', 'Accesorios', 'Peluche suave de Pikachu.', 259.50, 39, 1, 0, '', '434e96602cb408a3.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Peluche Pikachu 30 cm');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Peluche Kirby 25 cm', 'Accesorios', 'Peluche de Kirby, ideal para regalo.', 239.99, 16, 1, 0, '', '5e7285b3c1b78f81.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Peluche Kirby 25 cm');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Calendario Anime 2027', 'Accesorios', 'Calendario de pared con ilustraciones de anime.', 189.00, 27, 1, 1, '', '823e80d92e7f1639.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Calendario Anime 2027');

INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image)
SELECT 'Portavasos Ghibli (set de 4)', 'Accesorios', 'Set de 4 portavasos de corcho.', 129.00, 27, 1, 0, '', '711bf66127920c17.webp'
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Portavasos Ghibli (set de 4)');


-- Tabla para reportes de fallas.
CREATE TABLE IF NOT EXISTS bug_reports (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  type VARCHAR(60) NOT NULL,
  page VARCHAR(150) NOT NULL DEFAULT '',
  message TEXT NOT NULL,
  status ENUM('nuevo','en_revision','resuelto') NOT NULL DEFAULT 'nuevo',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_bug_status (status),
  INDEX idx_bug_user (user_id)
);
