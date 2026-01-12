CREATE DATABASE IF NOT EXISTS alucomass_db;
USE alucomass_db;

-- Categories table (Main categories)
CREATE TABLE categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    description TEXT,
    image VARCHAR(255),
    display_order INT DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Products table (UPDATED WITH price + price_label)
CREATE TABLE products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    category_id INT NOT NULL,
    parent_id INT NULL, -- For sub-products
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    description TEXT,
    short_description VARCHAR(500),
    image VARCHAR(255),
    gallery JSON, -- Store multiple images
    specifications JSON, -- Store product specs
    features TEXT,

    -- 🔹 Newly added columns
    price DECIMAL(10,2) NULL DEFAULT NULL COMMENT 'Product price - can be null for quote-only products',
    price_label VARCHAR(100) NULL DEFAULT NULL COMMENT 'Label for price display (e.g., "per unit", "per sqft", "per meter")',

    is_featured BOOLEAN DEFAULT FALSE,
    display_order INT DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE,
    FOREIGN KEY (parent_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Admin users table
CREATE TABLE admin_users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL,
    role ENUM('admin', 'editor') DEFAULT 'editor',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Contact submissions table
CREATE TABLE contact_submissions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(50),
    subject VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    status ENUM('new', 'read', 'replied') DEFAULT 'new',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default categories
INSERT INTO categories (name, slug, description, display_order) VALUES
('Aluminium Fabrications', 'aluminium-fabrications', 'Complete aluminum fabrication services including doors, windows, glass works, and more', 1),
('Manufacturing GI/GL Channels (AlucoFrames)', 'manufacturing-gi-gl-channels', 'Premium quality GI/GL channels and ceiling system accessories', 2),
('Aluco Supplies', 'aluco-supplies', 'Complete range of construction supplies including gypsum boards, accessories, and ceiling materials', 3);

-- Insert products for Aluminium Fabrications
INSERT INTO products (category_id, name, slug, short_description, description, display_order, is_featured) VALUES
(1, 'Aluminium Doors & Windows', 'aluminium-doors-windows', 'High-quality aluminum doors and windows for residential and commercial use', 'Custom-designed aluminum doors and windows offering durability, energy efficiency, and aesthetic appeal. Available in various designs and finishes.', 1, 1),
(1, 'Glass Works', 'glass-works', 'Professional glass installation and fabrication services', 'Complete glass solutions including tempered glass, laminated glass, and custom glass installations for doors, windows, partitions, and facades.', 2, 0),
(1, 'Interior & Exterior Cladding', 'interior-exterior-cladding', 'Modern cladding solutions for buildings', 'Premium aluminum cladding systems for both interior and exterior applications. Weather-resistant and aesthetically pleasing finishes.', 3, 1),
(1, 'Specialist in Ceilings', 'specialist-in-ceilings', 'Professional ceiling installation services', 'Expert ceiling solutions including suspended ceilings, metal ceilings, and decorative ceiling systems for commercial and residential projects.', 4, 0),
(1, 'Partitions', 'partitions', 'Modern partition systems for space management', 'Aluminum-framed partition systems ideal for offices, commercial spaces, and residential areas. Available with glass or solid panel options.', 5, 0),
(1, 'Steel & Stainless Steel Works', 'steel-stainless-steel-works', 'Precision steel fabrication services', 'Custom steel and stainless steel fabrication including structural works, railings, gates, and architectural metalwork.', 6, 0);

-- Insert products for Manufacturing GI/GL Channels (AlucoFrames)
INSERT INTO products (category_id, name, slug, short_description, description, display_order, is_featured) VALUES
(2, 'Furring Channels', 'furring-channels', 'High-quality furring channels for ceiling and wall framing', 'Premium GI/GL furring channels designed for suspended ceiling and wall framing systems. Available in standard sizes.', 1, 1),
(2, 'Omega Channels', 'omega-channels', 'Omega-shaped channels for structural support', 'Robust omega channels providing excellent structural support for ceiling and partition systems.', 2, 0),
(2, 'Loading/Main Channel', 'loading-main-channel', 'Heavy-duty main channels for primary framing', 'Strong loading channels designed to support main ceiling grid systems and handle heavy loads.', 3, 0),
(2, 'C Channels', 'c-channels', 'Versatile C-shaped channels for framing', 'Multi-purpose C channels suitable for various construction and framing applications.', 4, 0),
(2, 'L Channels', 'l-channels', 'L-shaped channels for edge finishing', 'Perfect for edge finishing and trim work in ceiling and partition installations.', 5, 0),
(2, 'Steel & Runners (65mm to 125mm)', 'steel-runners-65mm-125mm', 'Steel track runners in multiple sizes', 'Complete range of steel runners from 65mm to 125mm for partition and ceiling systems.', 6, 1);

-- Insert Steel & Runners sub-products
SET @steel_runners_id = (SELECT id FROM products WHERE slug = 'steel-runners-65mm-125mm' LIMIT 1);
INSERT INTO products (category_id, parent_id, name, slug, short_description, display_order) VALUES
(2, @steel_runners_id, '65mm Steel Runner', '65mm-steel-runner', 'Standard 65mm steel track runner', 1),
(2, @steel_runners_id, '75mm Steel Runner', '75mm-steel-runner', 'Standard 75mm steel track runner', 2),
(2, @steel_runners_id, '100mm Steel Runner', '100mm-steel-runner', 'Standard 100mm steel track runner', 3),
(2, @steel_runners_id, '125mm Steel Runner', '125mm-steel-runner', 'Standard 125mm steel track runner', 4);

-- Continue with more Manufacturing products
INSERT INTO products (category_id, name, slug, short_description, description, display_order) VALUES
(2, 'Specialist Channels', 'specialist-channels', 'Custom-designed specialty channels', 'Specialized channel profiles for unique construction requirements and custom applications.', 7),
(2, 'Ceiling Systems Supporting Accessories', 'ceiling-systems-accessories', 'Complete range of ceiling accessories', 'All necessary accessories for professional ceiling installations including clips, hangers, and connectors.', 8),
(2, 'Furring & Loading Connectors', 'furring-loading-connectors', 'Essential connectors for ceiling systems', 'High-quality connectors for secure attachment of furring and loading channels.', 9),
(2, 'Hanging Hooks', 'hanging-hooks', 'Durable hanging hooks for ceiling systems', 'Strong hanging hooks designed for suspending ceiling grids and supporting heavy loads.', 10),
(2, 'Other Connectors', 'other-connectors', 'Various connector types for construction', 'Comprehensive range of connectors for different construction and installation needs.', 11);

-- Insert products for Aluco Supplies
INSERT INTO products (category_id, name, slug, short_description, description, display_order, is_featured) VALUES
(3, 'Gypsum Board', 'gypsum-board', 'Premium quality gypsum boards', 'High-quality gypsum boards for walls and ceilings. Available in normal, moisture-resistant, and fire-resistant variants.', 1, 1);

-- Insert Gypsum Board sub-products
SET @gypsum_board_id = (SELECT id FROM products WHERE slug = 'gypsum-board' LIMIT 1);
INSERT INTO products (category_id, parent_id, name, slug, short_description, display_order) VALUES
(3, @gypsum_board_id, 'Normal Board', 'normal-board', 'Standard gypsum board for general applications', 1),
(3, @gypsum_board_id, 'Moisture-Resistant Board', 'moisture-resistant-board', 'Specially treated for high humidity areas', 2),
(3, @gypsum_board_id, 'Fire-Resistant Board', 'fire-resistant-board', 'Fire-rated gypsum board for enhanced safety', 3);

-- Continue with more Aluco Supplies products
INSERT INTO products (category_id, name, slug, short_description, description, display_order) VALUES
(3, 'Aluco Drill Bits', 'aluco-drill-bits', 'Professional-grade drill bits', 'High-quality drill bits designed for precise drilling in aluminum, steel, and gypsum materials.', 2),
(3, 'Joint Tape', 'joint-tape', 'Premium joint tape for seamless finishes', 'Self-adhesive joint tape for professional drywall finishing and crack prevention.', 3),
(3, 'Black Screws', 'black-screws', 'Durable black phosphate screws', 'Corrosion-resistant black screws for gypsum board and metal framing installations.', 4),
(3, 'Cement Board Screws', 'cement-board-screws', 'Heavy-duty screws for cement boards', 'Specially designed screws for secure cement board installation.', 5),
(3, 'Drop Anchors', 'drop-anchors', 'Reliable drop-in anchors', 'Heavy-duty drop anchors for concrete installations and ceiling suspensions.', 6),
(3, 'Tread Beams', 'tread-beams', 'Structural tread beams', 'Strong tread beams for floor and ceiling support systems.', 7),
(3, 'Metal Ceiling', 'metal-ceiling', 'Modern metal ceiling systems', 'Complete range of metal ceiling tiles and grid systems for commercial and residential use.', 8, 1);

-- Insert Metal Ceiling sub-products
SET @metal_ceiling_id = (SELECT id FROM products WHERE slug = 'metal-ceiling' LIMIT 1);
INSERT INTO products (category_id, parent_id, name, slug, short_description, display_order) VALUES
(3, @metal_ceiling_id, '2x2 Metal Ceiling Tiles', '2x2-metal-ceiling', '2ft x 2ft metal ceiling tiles', 1),
(3, @metal_ceiling_id, '2x1 Metal Ceiling Tiles', '2x1-metal-ceiling', '2ft x 1ft metal ceiling tiles', 2),
(3, @metal_ceiling_id, '4x1 Metal Ceiling Tiles', '4x1-metal-ceiling', '4ft x 1ft metal ceiling tiles', 3),
(3, @metal_ceiling_id, 'Strip Ceiling', 'strip-ceiling', 'Linear strip ceiling system', 4),
(3, @metal_ceiling_id, 'Bottom Ceiling', 'bottom-ceiling', 'Bottom ceiling panels', 5);

-- Insert default admin user (password: admin123)
INSERT INTO admin_users (username, password, email, role) VALUES
('admin', '$2y$10$ZqvEPLfR3pUG2RDi7DTrcOog3JrqHHrLuHxIqgYdQpGyF/EzHF9ZW', 'admin@alucomass.com', 'admin');
