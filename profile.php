<?php
session_start(); require_once "config.php";
if (!isset($_SESSION["user_id"])) { header("Location: login.php"); exit; }
$username = $_SESSION["username"] ?? "Member";
$posts = [];
if ($pdo) {
    $stmt = $pdo->prepare("SELECT content, created_at FROM posts WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->execute([$_SESSION["user_id"]]); $posts = $stmt->fetchAll();
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>My profile | AbilityConnect</title><link rel="stylesheet" href="style.css"></head><body>
<header class="site-header"><a class="brand" href="index.php"><span class="brand-mark">A</span> AbilityConnect</a><nav><a href="index.php">Home</a><a href="community.php">Community</a><a href="json.php">JSON</a><a href="xml.php">XML</a><a href="graphic_kudos.php">Projects</a><a class="active" href="profile.php">My profile</a><a class="nav-button" href="logout.php">Log out</a></nav></header>
<main class="section-wrap page-content"><section class="profile-card"><div class="profile-avatar"><?php echo htmlspecialchars(strtoupper(substr($username,0,1))); ?></div><p class="eyebrow">YOUR SPACE</p><h1><?php echo htmlspecialchars($username); ?></h1><p class="muted">Welcome to your AbilityConnect profile.</p><a class="button button-light" href="community.php">Go to community feed</a></section><div class="feed-title"><h2>Your posts</h2></div>
<?php if($posts): ?><div class="post-list"><?php foreach($posts as $post): ?><article class="post-card"><div class="post-content"><div class="post-meta"><strong>You</strong><span><?php echo htmlspecialchars($post["created_at"]); ?></span></div><p><?php echo nl2br(htmlspecialchars($post["content"])); ?></p></div></article><?php endforeach; ?></div><?php else: ?><div class="notice">You have not shared a post yet. Visit the community feed to make your first one.</div><?php endif; ?></main></body></html>