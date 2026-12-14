<?php
session_start();
require_once "config.php";
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    if (!$pdo) {
        $error = "Database is not connected yet. Import setup.sql and check config.php.";
    } else {
        $stmt = $pdo->prepare("SELECT id, username, password FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user["password"])) {
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["username"] = $user["username"];
            header("Location: profile.php");
            exit;
        }
        $error = "Email or password was not correct.";
    }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Log in | AbilityConnect</title><link rel="stylesheet" href="style.css"></head><body>
<header class="site-header"><a class="brand" href="index.php"><span class="brand-mark">A</span> AbilityConnect</a><nav><a href="index.php">Home</a><a href="register.php">Join us</a></nav></header>
<main class="form-page"><section class="form-card"><p class="eyebrow">WELCOME BACK</p><h1>Log in</h1><p class="muted">Good to have you here.</p>
<?php if ($error): ?><p class="message error"><?php echo htmlspecialchars($error); ?></p><?php endif; ?>
<form method="post"><label for="email">Email address</label><input id="email" name="email" type="email" required autocomplete="email"><label for="password">Password</label><input id="password" name="password" type="password" required autocomplete="current-password"><button class="button button-primary full-width" type="submit">Log in</button></form>
<p class="form-bottom">New to AbilityConnect? <a href="register.php">Create an account</a></p></section></main></body></html>