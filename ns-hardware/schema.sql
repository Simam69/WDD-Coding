-- Database schema for headwear e-commerce

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','customer') NOT NULL DEFAULT 'customer'
);

CREATE TABLE IF NOT EXISTS suppliers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  contact VARCHAR(100),
  phone VARCHAR(50),
  address VARCHAR(255)
);

CREATE TABLE IF NOT EXISTS categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  description TEXT
);

CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  description TEXT,
  price DECIMAL(10,2) NOT NULL,
  stock INT NOT NULL DEFAULT 0,
  category_id INT,
  supplier_id INT,
  image_url VARCHAR(255),
  size VARCHAR(50),
  color VARCHAR(50),
  material VARCHAR(100),
  brand VARCHAR(100),
  FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
  FOREIGN KEY (supplier_id) REFERENCES suppliers(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS customers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  phone VARCHAR(50),
  address VARCHAR(255),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_id INT NOT NULL,
  order_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  total_amount DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT NOT NULL,
  quantity INT NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Create a default admin user (change the password after first login)
INSERT INTO users (name, email, password, role)
VALUES ('Admin', 'admin@hardware.com', MD5('admin123'), 'admin')
ON DUPLICATE KEY UPDATE email = email;

-- Insert hardware categories
INSERT INTO categories (name, description) VALUES
('Hand Tools', 'Hammers, screwdrivers, wrenches, and other manual tools'),
('Power Tools', 'Electric drills, saws, sanders, and power equipment'),
('Fasteners', 'Screws, bolts, nuts, nails, and hardware fasteners'),
('Plumbing', 'Pipes, fittings, valves, and plumbing supplies'),
('Electrical', 'Wires, switches, outlets, and electrical components'),
('Safety Equipment', 'Safety glasses, gloves, helmets, and protective gear')
ON DUPLICATE KEY UPDATE name = name;

-- Insert sample suppliers
INSERT INTO suppliers (name, contact, phone, address) VALUES
('ToolMaster Pro', 'John Smith', '555-0101', '123 Industrial St, NY'),
('Hardware Direct', 'Sarah Johnson', '555-0102', '456 Supply Ave, CA'),
('BuildRight Co', 'Mike Wilson', '555-0103', '789 Construction Blvd, TX')
ON DUPLICATE KEY UPDATE name = name;

-- Insert sample hardware products
INSERT INTO products (name, description, price, stock, category_id, supplier_id, color, material, brand) VALUES
('Claw Hammer', 'Professional 16oz claw hammer with steel handle', 24.99, 50, 1, 1, 'Black', 'Steel', 'ProTools'),
('Cordless Drill', 'Powerful 18V cordless drill with battery pack', 89.99, 30, 2, 2, 'Blue', 'Plastic/Metal', 'PowerMax'),
('Wood Screws Set', 'Assorted wood screws pack - 100 pieces', 15.99, 75, 3, 3, 'Silver', 'Steel', 'FastenPro'),
('PVC Pipe Fittings', 'Standard PVC pipe fittings set', 34.99, 25, 4, 1, 'White', 'PVC', 'PlumbFix'),
('Electrical Wire', '12 AWG electrical wire - 50ft roll', 22.99, 40, 5, 2, 'Black', 'Copper', 'ElectroWire'),
('Safety Glasses', 'Clear safety glasses with side protection', 16.99, 60, 6, 3, 'Clear', 'Polycarbonate', 'SafeGuard')
ON DUPLICATE KEY UPDATE name = name;


