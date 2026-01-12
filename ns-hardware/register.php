<?php
session_start();
require_once 'db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name     = trim($_POST['name'] ?? '');
  $email    = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';
  $confirm_password = $_POST['confirm_password'] ?? '';

  if ($name === '' || $email === '' || $password === '' || $confirm_password === '') {
    $error = 'All fields are required.';
  } elseif ($password !== $confirm_password) {
    $error = 'Passwords do not match.';
  } elseif (strlen($password) < 6) {
    $error = 'Password must be at least 6 characters long.';
  } else {
    $emailEsc = mysqli_real_escape_string($conn, $email);
    $res = mysqli_query($conn, "SELECT id FROM users WHERE email = '$emailEsc'");
    if ($res && mysqli_num_rows($res) > 0) {
      $error = 'Email already registered. Please use a different email or login.';
    } else {
      $nameEsc  = mysqli_real_escape_string($conn, $name);
      $passHash = md5($password); // For demo only. Use password_hash in production.
      $sql = "INSERT INTO users (name, email, password, role) VALUES ('$nameEsc', '$emailEsc', '$passHash', 'customer')";
      if (mysqli_query($conn, $sql)) {
        $userId = mysqli_insert_id($conn);
        // Create basic customer profile
        mysqli_query($conn, "INSERT INTO customers (user_id) VALUES ($userId)");
        $_SESSION['user_id'] = $userId;
        $_SESSION['name']    = $name;
        $_SESSION['role']    = 'customer';
        header('Location: index.php');
        exit;
      } else {
        $error = 'Registration failed. Please try again.';
      }
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Create Account - Hardware Shop</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container" style="margin-top: 3rem; max-width: 500px;">
    <div style="text-align: center; margin-bottom: 2rem;">
      <h1>🔧 Hardware Shop</h1>
      <p class="tagline" style="color: #74b9ff; font-size: 1.1rem;">Quality Tools & Equipment for Every Project</p>
    </div>

    <div style="text-align: center; margin-bottom: 2rem;">
      <a href="index.php" style="background-color: #74b9ff;">← Back to Home</a>
    </div>

    <?php if ($error): ?>
      <div style="background-color: #fadbd8; color: #e74c3c; padding: 1rem; border-radius: 8px; margin-bottom: 2rem; text-align: center;">
        <?php echo htmlspecialchars($error); ?>
      </div>
    <?php endif; ?>

    <?php if ($success): ?>
      <div style="background-color: #d5f4e6; color: #27ae60; padding: 1rem; border-radius: 8px; margin-bottom: 2rem; text-align: center;">
        <?php echo htmlspecialchars($success); ?>
      </div>
    <?php endif; ?>

    <div style="background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
      <h2 style="color: #2c3e50; margin-bottom: 1.5rem; text-align: center;">Create New Account</h2>
      
      <form method="post">
        <div style="margin-bottom: 1.5rem;">
          <label style="display: block; margin-bottom: 0.5rem; color: #2c3e50; font-weight: bold;">Full Name</label>
          <input type="text" name="name" required style="width: 100%; padding: 0.8rem; border: 2px solid #ecf0f1; border-radius: 8px; font-size: 1rem;" value="<?php echo htmlspecialchars($name ?? ''); ?>" placeholder="Enter your full name">
        </div>
        
        <div style="margin-bottom: 1.5rem;">
          <label style="display: block; margin-bottom: 0.5rem; color: #2c3e50; font-weight: bold;">Email Address</label>
          <input type="email" name="email" required style="width: 100%; padding: 0.8rem; border: 2px solid #ecf0f1; border-radius: 8px; font-size: 1rem;" value="<?php echo htmlspecialchars($email ?? ''); ?>" placeholder="Enter your email address">
        </div>
        
        <div style="margin-bottom: 1.5rem;">
          <label style="display: block; margin-bottom: 0.5rem; color: #2c3e50; font-weight: bold;">Password</label>
          <input type="password" name="password" required style="width: 100%; padding: 0.8rem; border: 2px solid #ecf0f1; border-radius: 8px; font-size: 1rem;" placeholder="At least 6 characters">
        </div>
        
        <div style="margin-bottom: 2rem;">
          <label style="display: block; margin-bottom: 0.5rem; color: #2c3e50; font-weight: bold;">Confirm Password</label>
          <input type="password" name="confirm_password" required style="width: 100%; padding: 0.8rem; border: 2px solid #ecf0f1; border-radius: 8px; font-size: 1rem;" placeholder="Re-enter your password">
        </div>
        
        <button type="submit" style="width: 100%; background-color: #27ae60; color: white; padding: 1rem; border: none; border-radius: 8px; font-size: 1.1rem; font-weight: bold; cursor: pointer; transition: background-color 0.3s ease;">
          ✨ Create Account
        </button>
      </form>

      <div style="margin-top: 2rem; padding: 1.5rem; background-color: #f8f9fa; border-radius: 8px;">
        <h4 style="color: #2c3e50; margin-bottom: 1rem;">Account Benefits</h4>
        <ul style="margin: 0; padding-left: 1.5rem; color: #7f8c8d; font-size: 0.9rem;">
          <li>Track your orders and purchase history</li>
          <li>Faster checkout process</li>
          <li>Exclusive offers and promotions</li>
          <li>Personalized tool recommendations</li>
        </ul>
      </div>

      <div style="text-align: center; margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid #ecf0f1;">
        <p style="color: #7f8c8d; margin-bottom: 1rem;">Already have an account?</p>
        <a href="login.php" style="background-color: #74b9ff; color: white; padding: 0.8rem 2rem; text-decoration: none; border-radius: 8px; font-weight: bold;">
          🔐 Login Here
        </a>
      </div>
    </div>
  </div>
</body>
</html>