<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
  header('Location: login.php');
  exit;
}

// Handle add / update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $id      = intval($_POST['id'] ?? 0);
  $name    = mysqli_real_escape_string($conn, trim($_POST['name'] ?? ''));
  $contact = mysqli_real_escape_string($conn, trim($_POST['contact'] ?? ''));
  $phone   = mysqli_real_escape_string($conn, trim($_POST['phone'] ?? ''));
  $address = mysqli_real_escape_string($conn, trim($_POST['address'] ?? ''));

  if ($name !== '') {
    if ($id > 0) {
      $sql = "UPDATE suppliers SET name='$name', contact='$contact', phone='$phone', address='$address' WHERE id=$id";
    } else {
      $sql = "INSERT INTO suppliers (name, contact, phone, address) VALUES ('$name', '$contact', '$phone', '$address')";
    }
    mysqli_query($conn, $sql);
  }
  header('Location: suppliers.php');
  exit;
}

// Handle delete
if (isset($_GET['delete'])) {
  $id = intval($_GET['delete']);
  mysqli_query($conn, "DELETE FROM suppliers WHERE id=$id");
  header('Location: suppliers.php');
  exit;
}

$suppliers = mysqli_query($conn, "SELECT * FROM suppliers ORDER BY name");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Suppliers - NS Hardware</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h1>Suppliers</h1>
    <p><a href="dashboard.php">Back to Dashboard</a></p>

    <h2>Add / Edit Supplier</h2>
    <form method="post">
      <input type="hidden" name="id" value="0">
      <p>
        <label>Name<br>
          <input type="text" name="name" required>
        </label>
      </p>
      <p>
        <label>Contact Person<br>
          <input type="text" name="contact">
        </label>
      </p>
      <p>
        <label>Phone<br>
          <input type="text" name="phone">
        </label>
      </p>
      <p>
        <label>Address<br>
          <input type="text" name="address">
        </label>
      </p>
      <p><button type="submit">Add Supplier</button></p>
    </form>

    <h2>Existing Suppliers</h2>
    <table>
      <tr>
        <th>Name</th>
        <th>Contact</th>
        <th>Phone</th>
        <th>Address</th>
        <th>Actions</th>
      </tr>
      <?php if ($suppliers && mysqli_num_rows($suppliers) > 0): ?>
        <?php while ($s = mysqli_fetch_assoc($suppliers)): ?>
          <tr>
            <td><?php echo htmlspecialchars($s['name']); ?></td>
            <td><?php echo htmlspecialchars($s['contact']); ?></td>
            <td><?php echo htmlspecialchars($s['phone']); ?></td>
            <td><?php echo htmlspecialchars($s['address']); ?></td>
            <td>
              <!-- Simple delete; inline edit can be added if needed -->
              <a href="suppliers.php?delete=<?php echo $s['id']; ?>" onclick="return confirm('Delete this supplier?');">Delete</a>
            </td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="5">No suppliers found.</td></tr>
      <?php endif; ?>
    </table>
  </div>
</body>
</html>


