<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Sign Up</title>
  <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <?php
require_once '../auth/config.php';
// You can even move the registration PHP logic here if you want
?>
  <form action="../auth/register.php" method="post">
    <!-- form fields here -->
  </form>
</body>
</html>

  <main class="card">
    <h2>Create Account</h2>
    <form action="../auth/register.php" method="post" autocomplete="off">
      <label>
        Username
        <input type="text" name="username" required>
      </label>
      <label>
        Email
        <input type="email" name="email" required>
      </label>
      <label>
        Password
        <input type="password" name="password" required>
      </label>
      <label>
        Confirm Password
        <input type="password" name="confirm_password" required>
      </label>
      <button type="submit" class="btn">Register</button>
    </form>

    <p style="text-align:center;margin-top:10px;">
      Already have an account? <a href="login.php">Login</a>
    </p>
  </main>
</body>
</html>
