<?php
session_start();
require_once "config.php";
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    if (!$pdo) {
        $error = "Database is not connected yet. Import setup.sql and check config.php.";
    } elseif ($username === "" || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
        $error = "Enter a username, valid email, and password with at least 8 characters.";
    } else {
        try {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            $stmt->execute([$username, $email, $hash]);
            $_SESSION["user_id"] = $pdo->lastInsertId();
            $_SESSION["username"] = $username;
            header("Location: profile.php");
            exit;
        } catch (PDOException $e) {
            $error = "That username or email may already be in use.";
        }
    }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Join AbilityConnect</title><link rel="stylesheet" href="style.css"></head><body>
<header class="site-header"><a class="brand" href="index.php"><span class="brand-mark">A</span> AbilityConnect</a><nav><a href="index.php">Home</a><a href="login.php">Log in</a></nav></header>
<main class="form-page"><section class="form-card"><p class="eyebrow">GET STARTED</p><h1>Create your account</h1><p class="muted">Join the AbilityConnect community.</p>
<?php if ($error): ?><p class="message error"><?php echo htmlspecialchars($error); ?></p><?php endif; ?>
<form method="post" id="registerForm">
<label for="username">Username</label><input id="username" name="username" type="text" required maxlength="40" autocomplete="username">
<label for="email">Email address</label><input id="email" name="email" type="email" required autocomplete="email">
<label for="password">Password</label><input id="password" name="password" type="password" required minlength="8" autocomplete="new-password"><small>Use at least 8 characters.</small>
<button class="button button-primary full-width" type="submit">Create account</button></form>
<p class="form-bottom">Already a member? <a href="login.php">Log in</a></p></section></main>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script><script src="script.js"></script></body></html>