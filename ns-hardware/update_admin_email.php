<?php
require_once 'db.php';

echo "<h2>📧 Updating Admin Email</h2>";

// Update admin email from headwear.com to hardware.com
$sql = "UPDATE users SET email = 'admin@hardware.com' WHERE email = 'admin@headwear.com' AND role = 'admin'";

if (mysqli_query($conn, $sql)) {
    echo "<p>✅ Admin email updated to admin@hardware.com</p>";
} else {
    echo "<p>❌ Error updating admin email: " . mysqli_error($conn) . "</p>";
}

echo "<p><strong>New Admin Login:</strong></p>";
echo "<ul>";
echo "<li>Email: admin@hardware.com</li>";
echo "<li>Password: admin123</li>";
echo "</ul>";
echo "<p><a href='login.php' style='background-color: #74b9ff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Login with New Credentials →</a></p>";
?>

<style>
body { font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px; background-color: #f8f9fa; }
h2 { color: #2c3e50; }
p { margin: 10px 0; }
ul { background: white; padding: 20px; border-radius: 8px; }
</style>