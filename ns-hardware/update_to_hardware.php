<?php
// Script to update existing database from headwear to hardware categories
echo "<h2>🔧 Updating to Hardware Categories</h2>";

try {
    // Connect to database
    $conn = new mysqli("localhost", "root", "", "headwear_shop");
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    echo "<p>✅ Connected to database</p>";
    
    // Clear existing categories and products
    echo "<p>🗑️ Clearing old headwear data...</p>";
    $conn->query("DELETE FROM order_items");
    $conn->query("DELETE FROM orders");
    $conn->query("DELETE FROM products");
    $conn->query("DELETE FROM categories");
    $conn->query("DELETE FROM suppliers");
    
    // Insert hardware categories
    $categories = [
        "INSERT INTO categories (name, description) VALUES ('Hand Tools', 'Hammers, screwdrivers, wrenches, and other manual tools')",
        "INSERT INTO categories (name, description) VALUES ('Power Tools', 'Electric drills, saws, sanders, and power equipment')",
        "INSERT INTO categories (name, description) VALUES ('Fasteners', 'Screws, bolts, nuts, nails, and hardware fasteners')",
        "INSERT INTO categories (name, description) VALUES ('Plumbing', 'Pipes, fittings, valves, and plumbing supplies')",
        "INSERT INTO categories (name, description) VALUES ('Electrical', 'Wires, switches, outlets, and electrical components')",
        "INSERT INTO categories (name, description) VALUES ('Safety Equipment', 'Safety glasses, gloves, helmets, and protective gear')"
    ];
    
    foreach ($categories as $sql) {
        if ($conn->query($sql) === TRUE) {
            echo "<p>✅ Hardware category added</p>";
        }
    }
    
    // Insert hardware suppliers
    $suppliers = [
        "INSERT INTO suppliers (name, contact, phone, address) VALUES ('ToolMaster Pro', 'John Smith', '555-0101', '123 Industrial St, NY')",
        "INSERT INTO suppliers (name, contact, phone, address) VALUES ('Hardware Direct', 'Sarah Johnson', '555-0102', '456 Supply Ave, CA')",
        "INSERT INTO suppliers (name, contact, phone, address) VALUES ('BuildRight Co', 'Mike Wilson', '555-0103', '789 Construction Blvd, TX')"
    ];
    
    foreach ($suppliers as $sql) {
        if ($conn->query($sql) === TRUE) {
            echo "<p>✅ Hardware supplier added</p>";
        }
    }
    
    // Insert sample hardware products
    $products = [
        "INSERT INTO products (name, description, price, stock, category_id, supplier_id, color, material, brand) VALUES ('Claw Hammer', 'Professional 16oz claw hammer with steel handle', 24.99, 50, 1, 1, 'Black', 'Steel', 'ProTools')",
        "INSERT INTO products (name, description, price, stock, category_id, supplier_id, color, material, brand) VALUES ('Cordless Drill', 'Powerful 18V cordless drill with battery pack', 89.99, 30, 2, 2, 'Blue', 'Plastic/Metal', 'PowerMax')",
        "INSERT INTO products (name, description, price, stock, category_id, supplier_id, color, material, brand) VALUES ('Wood Screws Set', 'Assorted wood screws pack - 100 pieces', 15.99, 75, 3, 3, 'Silver', 'Steel', 'FastenPro')",
        "INSERT INTO products (name, description, price, stock, category_id, supplier_id, color, material, brand) VALUES ('PVC Pipe Fittings', 'Standard PVC pipe fittings set', 34.99, 25, 4, 1, 'White', 'PVC', 'PlumbFix')",
        "INSERT INTO products (name, description, price, stock, category_id, supplier_id, color, material, brand) VALUES ('Electrical Wire', '12 AWG electrical wire - 50ft roll', 22.99, 40, 5, 2, 'Black', 'Copper', 'ElectroWire')",
        "INSERT INTO products (name, description, price, stock, category_id, supplier_id, color, material, brand) VALUES ('Safety Glasses', 'Clear safety glasses with side protection', 16.99, 60, 6, 3, 'Clear', 'Polycarbonate', 'SafeGuard')"
    ];
    
    foreach ($products as $sql) {
        if ($conn->query($sql) === TRUE) {
            echo "<p>✅ Hardware product added</p>";
        }
    }
    
    echo "<h3>🎉 Update Complete!</h3>";
    echo "<p>Your website has been updated with hardware categories and products.</p>";
    echo "<p><strong>New Categories:</strong></p>";
    echo "<ul>";
    echo "<li>Hand Tools</li>";
    echo "<li>Power Tools</li>";
    echo "<li>Fasteners</li>";
    echo "<li>Plumbing</li>";
    echo "<li>Electrical</li>";
    echo "<li>Safety Equipment</li>";
    echo "</ul>";
    echo "<p><a href='index.php' style='background-color: #74b9ff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>View Hardware Store →</a></p>";
    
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