<?php

require_once 'session_config.php';
require 'connect.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if ($username === '' || $password === '' || $confirm_password === '') {

        $error = 'Please fill in all fields.';

    } elseif (strlen($username) < 3) {

        $error = 'Username must contain at least 3 characters.';

    } elseif (strlen($password) < 8) {

        $error = 'Password must contain at least 8 characters.';

    } elseif ($password !== $confirm_password) {

        $error = 'Passwords do not match.';

    } else {

        // Check existing username
        $stmt = $pdo->prepare(
            'SELECT id FROM users WHERE username = ?'
        );

        $stmt->execute([$username]);

        if ($stmt->fetch()) {

            $error = 'Username already exists. Please choose another.';

        } else {

            // Securely hash password
            $hashed_password = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            // Insert new user
            $stmt = $pdo->prepare(
                'INSERT INTO users (username, password)
                 VALUES (?, ?)'
            );

            $stmt->execute([
                $username,
                $hashed_password
            ]);

            header('Location: login.php');
            exit;
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register | EduSpace</title>

    <link rel="stylesheet" href="style.css">

</head>

<body class="auth-page">

    <div class="login-container">

        <div class="login-card">

            <h1>EduSpace</h1>

            <p class="login-subtitle">
                Your Gateway to Smart Learning
            </p>

            <h2>Create Your Account</h2>

            <p class="login-description">
                Join EduSpace and start your learning journey.
            </p>

            <?php if ($error): ?>

                <div class="error-message">
                    <?= htmlspecialchars($error) ?>
                </div>

            <?php endif; ?>

            <form method="POST">

                <div class="form-group">

                    <label for="username">Username</label>

                    <input
                        type="text"
                        id="username"
                        name="username"
                        placeholder="Choose a username"
                        value="<?= htmlspecialchars($username ?? '') ?>"
                        required
                    >

                </div>

                <div class="form-group">

                    <label for="password">Password</label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Create a password"
                        required
                    >

                </div>

                <div class="form-group">

                    <label for="confirm_password">
                        Confirm Password
                    </label>

                    <input
                        type="password"
                        id="confirm_password"
                        name="confirm_password"
                        placeholder="Confirm your password"
                        required
                    >

                </div>

                <button type="submit" class="login-button">
                    Create Account
                </button>

            </form>

            <p class="register-link">
                Already have an account?
                <a href="login.php">Login here</a>
            </p>

            <a href="index.php" class="back-home">
                ← Back to Home
            </a>

        </div>

    </div>

</body>

</html>
