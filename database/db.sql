CREATE DATABASE IF NOT EXISTS webvillas;
USE webvillas;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS villa_images;
DROP TABLE IF EXISTS villas;
DROP TABLE IF EXISTS users;

SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    account_activator INT NOT NULL,
    status ENUM('active', 'inactive') NOT NULL DEFAULT 'inactive',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    UNIQUE KEY uq_users_username (username),
    UNIQUE KEY uq_users_email (email)
);

CREATE TABLE villas (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    title VARCHAR(255) NOT NULL,
    county VARCHAR(100) NOT NULL,
    address VARCHAR(255) NOT NULL,
    telephone VARCHAR(30) NOT NULL,
    equipment VARCHAR(100) NOT NULL,
    latitude DECIMAL(10,8) NOT NULL,
    longitude DECIMAL(11,8) NOT NULL,
    rating TINYINT UNSIGNED NOT NULL,
    space INT UNSIGNED NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT chk_villas_rating CHECK (rating BETWEEN 1 AND 5),
    CONSTRAINT chk_villas_space CHECK (space > 0),

    CONSTRAINT fk_villas_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);

CREATE TABLE villa_images (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    villa_id INT UNSIGNED NOT NULL,
    user_id INT UNSIGNED NOT NULL,
    image_title VARCHAR(100) NOT NULL,
    image_filename VARCHAR(255) NOT NULL,
    is_primary TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    UNIQUE KEY uq_villa_images_filename (image_filename),

    CONSTRAINT fk_villa_images_villa
        FOREIGN KEY (villa_id) REFERENCES villas(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    CONSTRAINT fk_villa_images_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);

INSERT INTO users (id, username, password, email, account_activator, status)
VALUES
(1, 'mike', '$2y$09$GRR3cUOtoDTO3Dod6LagbelCMo6evrMfoa.3IiN0H192cAaR6ebKK', 'mike@mike.com', 60180, 'active'),
(3, 'john', '$2y$09$jSqV77DOgqyqBSc/2VcQDeIqrJrfwJ3UW9iFqYQ2XqjtpXzow0rci', 'john@john.com', 22293, 'active');

INSERT INTO villas (id, title, county, address, telephone, equipment, latitude, longitude, user_id, rating, space)
VALUES
(1, 'Theasis', 'Thrace', 'Makedonias 5', '2134323429', 'Pool', 40.64010000, 22.94440000, 1, 5, 100),
(2, 'Attica Villa', 'Attica', 'Georgiou 25', '2109625223', 'Pool', 37.98380000, 23.72750000, 1, 1, 125),
(3, 'Poseidon Beach Villas', 'Thrace', 'Marathonos 78', '2108655525', 'Pool', 38.05000000, 24.00000000, 1, 4, 450),
(4, 'Infinity White Complex', 'Peloponnese', 'Tulipas 1', '2106776622', 'Parking', 37.25400000, 22.76000000, 1, 4, 45),
(5, 'Villa Sunset Lagonisi', 'Crete', 'Alekou Panagouli', '2138887445', 'Sauna', 35.24010000, 24.80930000, 1, 4, 34),
(6, 'Georgias House', 'Peloponnese', 'Dodekanisou 90', '2162766555', 'Sauna', 37.50000000, 22.37000000, 1, 3, 55),
(7, 'The Athens Gate Hotel', 'Attica', 'Makedonias 5', '2898765442', 'Pool', 37.96810000, 23.72950000, 1, 1, 30),
(8, 'KD Vintage Home', 'Epirus', 'Lavriou 1', '2156873462', 'Pool', 39.66500000, 20.85370000, 3, 5, 50),
(9, 'Vrachokipos', 'Thrace', 'Souvala 32', '2134568773', 'Pool', 40.90000000, 25.50000000, 3, 3, 20),
(10, 'Castle By The Sea', 'Thrace', 'Venizelou 55', '2139876653', 'Pool', 40.85000000, 25.87000000, 3, 5, 20),
(11, 'Oceanfront', 'Crete', 'Makariou 69', '2123322223', 'Parking', 35.34000000, 25.13000000, 3, 4, 10),
(12, 'Quiet Oasis', 'Thrace', 'Papaflessa 165', '2919992772', 'Pool', 40.78000000, 25.12000000, 3, 1, 41),
(13, 'Woodland Shores', 'Epirus', 'Marathonos 102', '2109263636', 'Pool', 39.70000000, 20.90000000, 3, 3, 9),
(14, 'Cross Creek', 'Epirus', 'Agrafon 39', '2192383626', 'Gym', 39.72000000, 20.88000000, 3, 2, 40),
(15, 'Sunleo Spice', 'Thrace', 'Alekou Panagouli 76', '2123848948', 'Pool', 40.88000000, 25.60000000, 3, 2, 5);

INSERT INTO villa_images (villa_id, user_id, image_title, image_filename, is_primary)
VALUES
(1, 1, 'Villa Paradiso', 'villa_1_main.jpg', 1),
(2, 1, 'CaVo Villa', 'villa_2_main.jpg', 1),
(3, 1, 'Theasis Villa', 'villa_3_main.jpg', 1),
(4, 1, 'Infinity White Complex', 'villa_4_main.jpg', 1),
(5, 1, 'Villa Sunset Lagonisi', 'villa_5_main.jpg', 1),
(6, 1, 'Georgias House', 'villa_6_main.jpg', 1),
(7, 1, 'The Athens Gate Hotel', 'villa_7_main.jpg', 1),
(8, 3, 'KD Vintage Home', 'villa_8_main.jpg', 1),
(9, 3, 'Vrachokipos', 'villa_9_main.jpg', 1),
(10, 3, 'Castle By The Sea', 'villa_10_main.jpg', 1),
(11, 3, 'Oceanfront', 'villa_11_main.jpg', 1),
(12, 3, 'Quiet Oasis', 'villa_12_main.jpg', 1),
(13, 3, 'Woodland Shores', 'villa_13_main.jpg', 1),
(14, 3, 'Cross Creek', 'villa_14_main.jpg', 1),
(15, 3, 'Sunleo Spice', 'villa_15_main.jpg', 1);

