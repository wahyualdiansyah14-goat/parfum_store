CREATE DATABASE IF NOT EXISTS parfum_store CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE parfum_store;


CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    brand VARCHAR(100) NOT NULL,
    category ENUM('Pria', 'Wanita', 'Unisex') NOT NULL DEFAULT 'Unisex',
    price DECIMAL(10,2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    volume VARCHAR(50) NOT NULL COMMENT 'Contoh: 50ml, 100ml',
    description TEXT,
    image_url VARCHAR(500) DEFAULT NULL,
    top_notes VARCHAR(255) DEFAULT NULL,
    middle_notes VARCHAR(255) DEFAULT NULL,
    base_notes VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);


INSERT INTO products (name, brand, category, price, stock, volume, description, image_url, top_notes, middle_notes, base_notes) VALUES
('Bleu de Chanel', 'Chanel', 'Pria', 1850000, 15, '100ml', 'Aroma kayu aromatik yang segar dan elegan untuk pria modern. Cocok digunakan sehari-hari maupun acara formal.', 'https://images.unsplash.com/photo-1541643600914-78b084683702?w=400', 'Lemon, Grapefruit, Mint', 'Ginger, Nutmeg, Jasmine', 'Sandalwood, Cedar, Labdanum'),
('Miss Dior Blooming Bouquet', 'Dior', 'Wanita', 1650000, 20, '100ml', 'Buket bunga yang feminin dan menyegarkan. Aroma ringan yang cocok untuk penggunaan sehari-hari wanita aktif.', 'https://images.unsplash.com/photo-1592945403244-b3fbafd7f539?w=400', 'Pear, Sicilian Mandarin', 'Peony, Rose', 'White Musks'),
('CK One', 'Calvin Klein', 'Unisex', 650000, 30, '100ml', 'Parfum unisex ikonik dengan aroma segar dan bersih. Klasik yang tak lekang oleh waktu sejak 1994.', 'https://images.unsplash.com/photo-1563170351-be82bc888aa4?w=400', 'Bergamot, Green Tea, Cardamom', 'Rose, Jasmine, Violet', 'Amber, Musk, Sandalwood'),
('Sauvage', 'Dior', 'Pria', 1950000, 12, '100ml', 'Terinspirasi dari pemandangan barat yang luas. Aroma segar berbasis ambroxan dengan sentuhan kayu yang kuat.', 'https://images.unsplash.com/photo-1585386959984-a4155224a1ad?w=400', 'Calabrian Bergamot, Reggio Bergamot', 'Sichuan Pepper, Lavender', 'Ambroxan, Cedar, Labdanum'),
('La Vie Est Belle', 'Lancôme', 'Wanita', 1450000, 18, '75ml', 'Parfum dengan filosofi "hidup itu indah". Aroma iris dan praline yang manis dan mewah untuk wanita modern.', 'https://images.unsplash.com/photo-1549558549-415fe4c37b60?w=400', 'Black Currant, Pear', 'Iris, Jasmine, Orange Blossom', 'Praline, Vanilla, Patchouli'),
('Acqua di Gio', 'Giorgio Armani', 'Pria', 1250000, 25, '100ml', 'Terinspirasi dari laut Mediterania. Aroma aquatik yang segar dan maskulin, sempurna untuk musim panas.', 'https://images.unsplash.com/photo-1587017539504-67cfbddac569?w=400', 'Sicilian Lemon, Jasmine, Bergamot', 'Sea Notes, Freesia, Rosemary', 'White Musks, Cedar, Oakmoss'),
('Black Opium', 'Yves Saint Laurent', 'Wanita', 1550000, 14, '90ml', 'Parfum berani dengan aroma kopi dan vanilla. Untuk wanita yang tidak takut tampil beda dan menawan.', 'https://images.unsplash.com/photo-1523293182086-7651a899d37f?w=400', 'Pink Pepper, Orange Blossom, Pear', 'Coffee, Jasmine', 'Vanilla, Patchouli, Cashmere'),
('Daisy', 'Marc Jacobs', 'Wanita', 980000, 22, '50ml', 'Aroma bunga liar yang segar dan penuh keceriaan. Cocok untuk wanita muda yang aktif dan ceria.', 'https://images.unsplash.com/photo-1571781926291-c477ebfd024b?w=400', 'Strawberry, Violet Leaves, Grapefruit', 'Gardenia, Violet, Jasmine', 'Musk, Sandalwood, Vanilla');
