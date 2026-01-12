<?php
session_start();
require_once 'db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email    = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';

  if ($email === '' || $password === '') {
    $error = 'Email and password are required.';
  } else {
    $emailEsc = mysqli_real_escape_string($conn, $email);
    $passHash = md5($password);
    $sql = "SELECT * FROM users WHERE email = '$emailEsc' AND password = '$passHash' LIMIT 1";
    $res = mysqli_query($conn, $sql);
    if ($res && mysqli_num_rows($res) === 1) {
      $user = mysqli_fetch_assoc($res);
      $_SESSION['user_id'] = $user['id'];
      $_SESSION['name']    = $user['name'];
      $_SESSION['role']    = $user['role'];
      if ($user['role'] === 'admin') {
        header('Location: dashboard.php');
      } else {
        header('Location: index.php');
      }
      exit;
    } else {
      $error = 'Invalid email or password.';
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Hardware Shop</title>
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

    <div style="background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
      <h2 style="color: #2c3e50; margin-bottom: 1.5rem; text-align: center;">Login to Your Account</h2>
      
      <form method="post">
        <div style="margin-bottom: 1.5rem;">
          <label style="display: block; margin-bottom: 0.5rem; color: #2c3e50; font-weight: bold;">Email Address</label>
          <input type="email" name="email" required style="width: 100%; padding: 0.8rem; border: 2px solid #ecf0f1; border-radius: 8px; font-size: 1rem;" value="<?php echo htmlspecialchars($email ?? ''); ?>">
        </div>
        
        <div style="margin-bottom: 2rem;">
          <label style="display: block; margin-bottom: 0.5rem; color: #2c3e50; font-weight: bold;">Password</label>
          <input type="password" name="password" required style="width: 100%; padding: 0.8rem; border: 2px solid #ecf0f1; border-radius: 8px; font-size: 1rem;">
        </div>
        
        <button type="submit" style="width: 100%; background-color: #74b9ff; color: white; padding: 1rem; border: none; border-radius: 8px; font-size: 1.1rem; font-weight: bold; cursor: pointer; transition: background-color 0.3s ease;">
          🔐 Login
        </button>
      </form>

      <div style="margin-top: 2rem; padding: 1.5rem; background-color: #f8f9fa; border-radius: 8px;">
        <h4 style="color: #2c3e50; margin-bottom: 1rem;">Admin Access</h4>
      </div>

      <div style="text-align: center; margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid #ecf0f1;">
        <p style="color: #7f8c8d; margin-bottom: 1rem;">Don't have an account?</p>
        <a href="register.php" style="background-color: #27ae60; color: white; padding: 0.8rem 2rem; text-decoration: none; border-radius: 8px; font-weight: bold;">
          ✨ Create New Account
        </a>
      </div>
    </div>
  </div>
</body>
</html>