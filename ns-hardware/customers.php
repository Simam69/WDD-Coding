<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
  header('Location: login.php');
  exit;
}

// Fetch customers with user info
$sql = "SELECT c.id, u.name, u.email, c.phone, c.address
        FROM customers c
        JOIN users u ON c.user_id = u.id
        ORDER BY u.name";
$customers = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
  <title>Customers - NS Hardware</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h1>Customers</h1>
    <p><a href="dashboard.php">Back to Dashboard</a></p>

    <table>
      <tr>
        <th>Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Address</th>
      </tr>
      <?php if ($customers && mysqli_num_rows($customers) > 0): ?>
        <?php while ($c = mysqli_fetch_assoc($customers)): ?>
          <tr>
            <td><?php echo htmlspecialchars($c['name']); ?></td>
            <td><?php echo htmlspecialchars($c['email']); ?></td>
            <td><?php echo htmlspecialchars($c['phone']); ?></td>
            <td><?php echo htmlspecialchars($c['address']); ?></td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="4">No customers found.</td></tr>
      <?php endif; ?>
    </table>
  </div>
</body>
</html>


