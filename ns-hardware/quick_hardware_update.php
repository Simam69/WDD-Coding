<?php
require_once 'db.php';

echo "<h2>🔧 Quick Hardware Update</h2>";

// Clear and update categories
$queries = [
    "DELETE FROM order_items",
    "DELETE FROM orders", 
    "DELETE FROM products",
    "DELETE FROM categories",
    "DELETE FROM suppliers",
    
    // Insert hardware categories
    "INSERT INTO categories (id, name, description) VALUES (1, 'Hand Tools', 'Hammers, screwdrivers, wrenches, and other manual tools')",
    "INSERT INTO categories (id, name, description) VALUES (2, 'Power Tools', 'Electric drills, saws, sanders, and power equipment')",
    "INSERT INTO categories (id, name, description) VALUES (3, 'Fasteners', 'Screws, bolts, nuts, nails, and hardware fasteners')",
    "INSERT INTO categories (id, name, description) VALUES (4, 'Plumbing', 'Pipes, fittings, valves, and plumbing supplies')",
    "INSERT INTO categories (id, name, description) VALUES (5, 'Electrical', 'Wires, switches, outlets, and electrical components')",
    "INSERT INTO categories (id, name, description) VALUES (6, 'Safety Equipment', 'Safety glasses, gloves, helmets, and protective gear')",
    
    // Insert hardware suppliers
    "INSERT INTO suppliers (id, name, contact, phone, address) VALUES (1, 'ToolMaster Pro', 'John Smith', '555-0101', '123 Industrial St, NY')",
    "INSERT INTO suppliers (id, name, contact, phone, address) VALUES (2, 'Hardware Direct', 'Sarah Johnson', '555-0102', '456 Supply Ave, CA')",
    "INSERT INTO suppliers (id, name, contact, phone, address) VALUES (3, 'BuildRight Co', 'Mike Wilson', '555-0103', '789 Construction Blvd, TX')",
    
    // Insert hardware products
    "INSERT INTO products (name, description, price, stock, category_id, supplier_id, color, material, brand) VALUES ('Claw Hammer', 'Professional 16oz claw hammer with steel handle', 24.99, 50, 1, 1, 'Black', 'Steel', 'ProTools')",
    "INSERT INTO products (name, description, price, stock, category_id, supplier_id, color, material, brand) VALUES ('Cordless Drill', 'Powerful 18V cordless drill with battery pack', 89.99, 30, 2, 2, 'Blue', 'Plastic/Metal', 'PowerMax')",
    "INSERT INTO products (name, description, price, stock, category_id, supplier_id, color, material, brand) VALUES ('Wood Screws Set', 'Assorted wood screws pack - 100 pieces', 15.99, 75, 3, 3, 'Silver', 'Steel', 'FastenPro')",
    "INSERT INTO products (name, description, price, stock, category_id, supplier_id, color, material, brand) VALUES ('PVC Pipe Fittings', 'Standard PVC pipe fittings set', 34.99, 25, 4, 1, 'White', 'PVC', 'PlumbFix')",
    "INSERT INTO products (name, description, price, stock, category_id, supplier_id, color, material, brand) VALUES ('Electrical Wire', '12 AWG electrical wire - 50ft roll', 22.99, 40, 5, 2, 'Black', 'Copper', 'ElectroWire')",
    "INSERT INTO products (name, description, price, stock, category_id, supplier_id, color, material, brand) VALUES ('Safety Glasses', 'Clear safety glasses with side protection', 16.99, 60, 6, 3, 'Clear', 'Polycarbonate', 'SafeGuard')"
];

foreach ($queries as $query) {
    if (mysqli_query($conn, $query)) {
        echo "<p>✅ Query executed successfully</p>";
    } else {
        echo "<p>❌ Error: " . mysqli_error($conn) . "</p>";
    }
}

echo "<h3>🎉 Hardware Categories Updated!</h3>";
echo "<p><a href='index.php' style='background-color: #74b9ff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>View Hardware Store →</a></p>";
?>

<style>
body { font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px; background-color: #f8f9fa; }
h2, h3 { color: #2c3e50; }
p { margin: 5px 0; }
</style>