<?php
// Database setup script for HeadStyle headwear e-commerce
$servername = "localhost";
$username = "root";
$password = "";

try {
    // Create connection
    $conn = new mysqli($servername, $username, $password);
    
    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    echo "<h2>🧢 HeadStyle Database Setup</h2>";
    
    // Create database
    $sql = "CREATE DATABASE IF NOT EXISTS headwear_shop";
    if ($conn->query($sql) === TRUE) {
        echo "<p>✅ Database 'headwear_shop' created successfully</p>";
    } else {
        echo "<p>❌ Error creating database: " . $conn->error . "</p>";
    }
    
    // Select the database
    $conn->select_db("headwear_shop");
    
    // Read and execute schema.sql
    $schema = file_get_contents('schema.sql');
    if ($schema === false) {
        die("<p>❌ Could not read schema.sql file</p>");
    }
    
    // Split the schema into individual statements
    $statements = explode(';', $schema);
    
    foreach ($statements as $statement) {
        $statement = trim($statement);
        if (!empty($statement)) {
            if ($conn->query($statement) === TRUE) {
                // Only show success for CREATE and INSERT statements
                if (stripos($statement, 'CREATE') === 0) {
                    $table_name = '';
                    if (preg_match('/CREATE TABLE.*?`?(\w+)`?/i', $statement, $matches)) {
                        $table_name = $matches[1];
                    }
                    echo "<p>✅ Table '$table_name' created successfully</p>";
                } elseif (stripos($statement, 'INSERT') === 0) {
                    echo "<p>✅ Sample data inserted</p>";
                }
            } else {
                echo "<p>⚠️ Note: " . $conn->error . "</p>";
            }
        }
    }
    
    echo "<h3>🎉 Setup Complete!</h3>";
    echo "<p>Your HeadStyle headwear e-commerce database is ready to use.</p>";
    echo "<p><strong>Admin Login:</strong></p>";
    echo "<ul>";
    echo "<li>Email: admin@headwear.com</li>";
    echo "<li>Password: admin123</li>";
    echo "</ul>";
    echo "<p><a href='index.php' style='background-color: #74b9ff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Go to HeadStyle Store →</a></p>";
    
    $conn->close();
    
} catch (Exception $e) {
    echo "<p>❌ Error: " . $e->getMessage() . "</p>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HeadStyle Setup</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            max-width: 800px; 
            margin: 50px auto; 
            padding: 20px; 
            background-color: #f8f9fa;
        }
        h2 { color: #2c3e50; }
        p { margin: 10px 0; }
        ul { background: white; padding: 20px; border-radius: 8px; }
    </style>
</head>
<body>
</body>
</html>