<?php
// Save a new post for the signed-in member.
session_start();
require_once "config.php";
if (!isset($_SESSION["user_id"])) { header("Location: login.php"); exit; }
$content = trim($_POST["content"] ?? "");
if ($pdo && $content !== "" && strlen($content) <= 1000) {
    $stmt = $pdo->prepare("INSERT INTO posts (user_id, content) VALUES (?, ?)");
    $stmt->execute([$_SESSION["user_id"], $content]);
}
header("Location: community.php");
exit;
?>