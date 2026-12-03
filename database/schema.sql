CREATE TABLE IF NOT EXISTS publicadores (
    id_pub VARCHAR(4) NOT NULL,
    nombre_pub VARCHAR(30) NOT NULL,
    ciudad VARCHAR(15) NOT NULL,
    estado VARCHAR(2) NOT NULL,
    PRIMARY KEY (id_pub)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS tiendas (
    id_tienda VARCHAR(4) NOT NULL,
    nombre_tienda VARCHAR(40) NOT NULL,
    direcc_tienda VARCHAR(40) NOT NULL,
    ciudad VARCHAR(15) NOT NULL,
    estado VARCHAR(2) NOT NULL,
    pais VARCHAR(3) NOT NULL,
    cod_postal VARCHAR(5) NOT NULL,
    terminos VARCHAR(6) NOT NULL,
    PRIMARY KEY (id_tienda)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS titulos (
    id_titulo VARCHAR(6) NOT NULL,
    titulo VARCHAR(60) NOT NULL,
    tipo VARCHAR(15) NOT NULL,
    id_pub VARCHAR(4) NOT NULL,
    precio DOUBLE DEFAULT NULL,
    avance DOUBLE DEFAULT NULL,
    total_ventas INT DEFAULT NULL,
    notas VARCHAR(255) NOT NULL,
    fecha_pub DATETIME NOT NULL,
    contrato CHAR(1) NOT NULL,
    PRIMARY KEY (id_titulo),
    CONSTRAINT fk_titulos_publicadores FOREIGN KEY (id_pub)
        REFERENCES publicadores (id_pub)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO publicadores (id_pub, nombre_pub, ciudad, estado) VALUES
('0736', 'New Age Books', 'Boston', 'MA'),
('0877', 'Binnet & Hardley', 'Washington', 'DC'),
('1389', 'Algodata Infosystems', 'Berkeley', 'CA');

INSERT IGNORE INTO tiendas
(id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos) VALUES
('7066', 'Barnum''s', '567 Pasadena Ave.', 'Tustin', 'CA', 'USA', '92789', 'Net 30'),
('7067', 'News & Brews', '577 First St.', 'Los Gatos', 'CA', 'USA', '96745', 'Net 30'),
('7131', 'Doc-U-Mat: Quality Laundry and Books', '24-A Avrogado Way', 'Remulade', 'WA', 'USA', '98014', 'Net 60'),
('8042', 'Bookbeat', '679 Carson St.', 'Portland', 'OR', 'USA', '89076', 'Net 30'),
('6380', 'Eric the Read Books', '788 Catamaugus Ave.', 'Seattle', 'WA', 'USA', '98056', 'Net 60'),
('7896', 'Fricative Bookshop', '89 Madison St.', 'Fremont', 'CA', 'USA', '90019', 'Net 60'),
('5023', 'Thoreau Reading Discount Chain', '20435 Walden Expressway', 'Concord', 'MA', 'USA', '01776', 'Net 60');

INSERT IGNORE INTO titulos
(id_titulo, titulo, tipo, id_pub, precio, avance, total_ventas, notas, fecha_pub, contrato) VALUES
('BU1032', 'The Busy Executive''s Database Guide', 'business', '1389', 20, 5000, 4095, 'An overview of available database systems with emphasis on common business applications.', '1986-06-12 12:00:00', '1'),
('BU1111', 'Cooking with Computers: Surreptitious Balance Sheets', 'business', '1389', 12, 5000, 3876, 'Helpful hints on how to use your electronic resources to the best advantage.', '1988-06-09 12:00:00', '1'),
('BU2075', 'You Can Combat Computer Stress!', 'business', '0736', 2.99, 10125, 18722, 'The latest techniques for living with the electronic office.', '1985-06-30 12:00:00', '1'),
('MC3021', 'The Gourmet Microwave', 'mod_cook', '0877', 2.99, 15000, 22246, 'Traditional French gourmet recipes adapted for microwave cooking.', '1985-06-18 12:00:00', '1'),
('PC1035', 'But Is It User Friendly?', 'popular_comp', '1389', 23, 7000, 8780, 'A survey of software for the naive user.', '1986-06-30 12:00:00', '1'),
('PS2091', 'Is Anger the Enemy?', 'psychology', '0736', 11, 2275, 2045, 'A study of the effects of strong emotions on the body.', '1989-06-15 12:00:00', '1'),
('TC7777', 'Sushi, Anyone?', 'trad_cook', '0877', 15, 8000, 4095, 'Detailed instructions on how to make authentic Japanese sushi.', '1987-06-12 12:00:00', '1');
