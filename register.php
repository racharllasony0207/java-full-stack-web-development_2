<?php
// This makes the $pdo connection available
require_once __DIR__ . '/../auth/config.php';
?>

<?php
// =======================================
// register.php - Handles user registration
// =======================================

require_once __DIR__ . '/config.php';  // Include DB connection

// If the form was submitted (POST method)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect and sanitize form inputs
    $username         = trim($_POST['username'] ?? '');
    $email            = trim($_POST['email'] ?? '');
    $password         = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    $errors = [];

    // 1️⃣ Validate required fields
    if ($username === '' || $email === '' || $password === '' || $confirm_password === '') {
        $errors[] = 'All fields are required.';
    }

    // 2️⃣ Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email format.';
    }

    // 3️⃣ Validate password match
    if ($password !== $confirm_password) {
        $errors[] = 'Passwords do not match.';
    }

    // 4️⃣ Check if username or email already exists
    if (empty($errors)) {
        $checkStmt = $pdo->prepare("SELECT id FROM users WHERE username = :username OR email = :email LIMIT 1");
        $checkStmt->execute(['username' => $username, 'email' => $email]);
        $existingUser = $checkStmt->fetch();

        if ($existingUser) {
            $errors[] = 'Username or Email already exists.';
        }
    }

    // 5️⃣ If no errors → Insert user into DB
    if (empty($errors)) {
        // Hash the password before storing
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $insertStmt = $pdo->prepare("
            INSERT INTO users (username, email, password)
            VALUES (:username, :email, :password)
        ");
        $insertStmt->execute([
            'username' => $username,
            'email'    => $email,
            'password' => $hashedPassword
        ]);

        // Redirect to login page after success
        header('Location: ../public/login.php?registered=1');
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <link rel="stylesheet" href="../public/css/styles.css">
</head>
<body>
    <main class="card">
        <h2>Create Account</h2>

        <?php if (!empty($errors)): ?>
            <div class="error-box">
                <?php foreach ($errors as $error): ?>
                    <p>⚠️ <?= htmlspecialchars($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form action="register.php" method="post" autocomplete="off">
            <label>
                Username
                <input type="text" name="username" value="<?= htmlspecialchars($username ?? '') ?>" required>
            </label>
            <label>
                Email
                <input type="email" name="email" value="<?= htmlspecialchars($email ?? '') ?>" required>
            </label>
            <label>
                Password
                <input type="password" name="password" required>
            </label>
            <label>
                Confirm Password
                <input type="password" name="confirm_password" required>
            </label>
            <button type="submit" class="btn">Sign Up</button>
        </form>

        <p style="text-align:center;margin-top:10px;">
            Already have an account? <a href="../public/login.php">Login</a>
                </p>
    </main>
</body>
</html>
