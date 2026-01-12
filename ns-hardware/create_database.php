<?php
// Simple database creation script
echo "<h2>🧢 Creating HeadStyle Database</h2>";

try {
    // Connect to MySQL without selecting a database first
    $conn = new mysqli("localhost", "root", "");
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    echo "<p>✅ Connected to MySQL server</p>";
    
    // Create database
    $sql = "CREATE DATABASE IF NOT EXISTS headwear_shop";
    if ($conn->query($sql) === TRUE) {
        echo "<p>✅ Database 'headwear_shop' created successfully</p>";
    } else {
        echo "<p>❌ Error creating database: " . $conn->error . "</p>";
    }
    
    // Now select the database
    $conn->select_db("headwear_shop");
    echo "<p>✅ Selected headwear_shop database</p>";
    
    // Create tables
    $tables = [
        "CREATE TABLE IF NOT EXISTS users (
          id INT AUTO_INCREMENT PRIMARY KEY,
          name VARCHAR(100) NOT NULL,
          email VARCHAR(150) NOT NULL UNIQUE,
          password VARCHAR(255) NOT NULL,
          role ENUM('admin','customer') NOT NULL DEFAULT 'customer'
        )",
        
        "CREATE TABLE IF NOT EXISTS suppliers (
          id INT AUTO_INCREMENT PRIMARY KEY,
          name VARCHAR(150) NOT NULL,
          contact VARCHAR(100),
          phone VARCHAR(50),
          address VARCHAR(255)
        )",
        
        "CREATE TABLE IF NOT EXISTS categories (
          id INT AUTO_INCREMENT PRIMARY KEY,
          name VARCHAR(100) NOT NULL,
          description TEXT
        )",
        
        "CREATE TABLE IF NOT EXISTS products (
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
        )",
        
        "CREATE TABLE IF NOT EXISTS customers (
          id INT AUTO_INCREMENT PRIMARY KEY,
          user_id INT NOT NULL,
          phone VARCHAR(50),
          address VARCHAR(255),
          FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        )",
        
        "CREATE TABLE IF NOT EXISTS orders (
          id INT AUTO_INCREMENT PRIMARY KEY,
          customer_id INT NOT NULL,
          order_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
          total_amount DECIMAL(10,2) NOT NULL,
          FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE
        )",
        
        "CREATE TABLE IF NOT EXISTS order_items (
          id INT AUTO_INCREMENT PRIMARY KEY,
          order_id INT NOT NULL,
          product_id INT NOT NULL,
          quantity INT NOT NULL,
          price DECIMAL(10,2) NOT NULL,
          FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
          FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
        )"
    ];
    
    foreach ($tables as $sql) {
        if ($conn->query($sql) === TRUE) {
            echo "<p>✅ Table created successfully</p>";
        } else {
            echo "<p>❌ Error creating table: " . $conn->error . "</p>";
        }
    }
    
    // Insert admin user
    $admin_sql = "INSERT IGNORE INTO users (name, email, password, role) VALUES ('Admin', 'admin@hardware.com', MD5('admin123'), 'admin')";
    if ($conn->query($admin_sql) === TRUE) {
        echo "<p>✅ Admin user created</p>";
    }
    
    // Insert categories
    $categories = [
        "INSERT IGNORE INTO categories (name, description) VALUES ('Hand Tools', 'Hammers, screwdrivers, wrenches, and other manual tools')",
        "INSERT IGNORE INTO categories (name, description) VALUES ('Power Tools', 'Electric drills, saws, sanders, and power equipment')",
        "INSERT IGNORE INTO categories (name, description) VALUES ('Fasteners', 'Screws, bolts, nuts, nails, and hardware fasteners')",
        "INSERT IGNORE INTO categories (name, description) VALUES ('Plumbing', 'Pipes, fittings, valves, and plumbing supplies')",
        "INSERT IGNORE INTO categories (name, description) VALUES ('Electrical', 'Wires, switches, outlets, and electrical components')",
        "INSERT IGNORE INTO categories (name, description) VALUES ('Safety Equipment', 'Safety glasses, gloves, helmets, and protective gear')"
    ];
    
    foreach ($categories as $sql) {
        if ($conn->query($sql) === TRUE) {
            echo "<p>✅ Category added</p>";
        }
    }
    
    // Insert suppliers
    $suppliers = [
        "INSERT IGNORE INTO suppliers (name, contact, phone, address) VALUES ('ToolMaster Pro', 'John Smith', '555-0101', '123 Industrial St, NY')",
        "INSERT IGNORE INTO suppliers (name, contact, phone, address) VALUES ('Hardware Direct', 'Sarah Johnson', '555-0102', '456 Supply Ave, CA')",
        "INSERT IGNORE INTO suppliers (name, contact, phone, address) VALUES ('BuildRight Co', 'Mike Wilson', '555-0103', '789 Construction Blvd, TX')"
    ];
    
    foreach ($suppliers as $sql) {
        if ($conn->query($sql) === TRUE) {
            echo "<p>✅ Supplier added</p>";
        }
    }
    
    // Insert sample products
    $products = [
        "INSERT IGNORE INTO products (name, description, price, stock, category_id, supplier_id, color, material, brand) VALUES ('Claw Hammer', 'Professional 16oz claw hammer with steel handle', 24.99, 50, 1, 1, 'Black', 'Steel', 'ProTools')",
        "INSERT IGNORE INTO products (name, description, price, stock, category_id, supplier_id, color, material, brand) VALUES ('Cordless Drill', 'Powerful 18V cordless drill with battery pack', 89.99, 30, 2, 2, 'Blue', 'Plastic/Metal', 'PowerMax')",
        "INSERT IGNORE INTO products (name, description, price, stock, category_id, supplier_id, color, material, brand) VALUES ('Wood Screws Set', 'Assorted wood screws pack - 100 pieces', 15.99, 75, 3, 3, 'Silver', 'Steel', 'FastenPro')",
        "INSERT IGNORE INTO products (name, description, price, stock, category_id, supplier_id, color, material, brand) VALUES ('PVC Pipe Fittings', 'Standard PVC pipe fittings set', 34.99, 25, 4, 1, 'White', 'PVC', 'PlumbFix')",
        "INSERT IGNORE INTO products (name, description, price, stock, category_id, supplier_id, color, material, brand) VALUES ('Electrical Wire', '12 AWG electrical wire - 50ft roll', 22.99, 40, 5, 2, 'Black', 'Copper', 'ElectroWire')",
        "INSERT IGNORE INTO products (name, description, price, stock, category_id, supplier_id, color, material, brand) VALUES ('Safety Glasses', 'Clear safety glasses with side protection', 16.99, 60, 6, 3, 'Clear', 'Polycarbonate', 'SafeGuard')"
    ];
    
    foreach ($products as $sql) {
        if ($conn->query($sql) === TRUE) {
            echo "<p>✅ Product added</p>";
        }
    }
    
    echo "<h3>🎉 Database Setup Complete!</h3>";
    echo "<p><strong>Admin Login:</strong></p>";
    echo "<ul><li>Email: admin@hardware.com</li><li>Password: admin123</li></ul>";
    echo "<p><a href='index.php' style='background-color: #74b9ff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Go to Hardware Shop →</a></p>";
    
    $conn->close();
    
} catch (Exception $e) {
    echo "<p>❌ Error: " . $e->getMessage() . "</p>";
}
?>

<style>
body { font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px; background-color: #f8f9fa; }
h2, h3 { color: #2c3e50; }
p { margin: 10px 0; }
ul { background: white; padding: 20px; border-radius: 8px; }
</style>