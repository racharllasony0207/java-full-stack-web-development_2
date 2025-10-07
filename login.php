<?php
// ==============================
// login.php - Handles user login
// ==============================

require_once __DIR__ . '/config.php';

// If the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifier = trim($_POST['identifier'] ?? '');  // Username or Email
    $password   = $_POST['password'] ?? '';

    $errors = [];

    // 1️⃣ Check required fields
    if ($identifier === '' || $password === '') {
        $errors[] = 'All fields are required.';
    }

    if (empty($errors)) {
        // 2️⃣ Check if user exists (by username OR email)
        $stmt = $pdo->prepare("
            SELECT * FROM users 
            WHERE username = :identifier OR email = :identifier 
            LIMIT 1
        ");
        $stmt->execute(['identifier' => $identifier]);
        $user = $stmt->fetch();

        // 3️⃣ Verify password if user found
        if ($user && password_verify($password, $user['password'])) {
            // 4️⃣ Store user data in session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['logged_in'] = true;

            // Redirect to dashboard after login
            header('Location: ../public/dashboard.php');
            exit();
        } else {
            $errors[] = 'Incorrect username/email or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="../public/css/styles.css">
</head>
<body>
    <main class="card">
        <h2>Login</h2>

        <?php if (isset($_GET['registered'])): ?>
            <div class="success-box">✅ Registration successful. Please log in.</div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div class="error-box">
                <?php foreach ($errors as $error): ?>
                    <p>⚠️ <?= htmlspecialchars($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form action="login.php" method="post" autocomplete="off">
            <label>
                Username or Email
                <input type="text" name="identifier" value="<?= htmlspecialchars($identifier ?? '') ?>" required>
            </label>
            <label>
                Password
                <input type="password" name="password" required>
            </label>
            <button type="submit" class="btn">Login</button>
            <p>YOU ARE SUCCESFULLY LOGGED IN</P>
        </form>
        <form id="loginForm">
    <input type="text" name="identifier" placeholder="Username or Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Login</button>
    <p>  </p>
</form>

        <p style="text-align:center;margin-top:10px;">
            Don't have an account? <a href="../public/register.php">Sign Up</a>
        </p>
    </main>
</body>
</html>
