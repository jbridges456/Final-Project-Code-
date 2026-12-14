<?php
session_start(); require_once "config.php";
$posts = [];
if ($pdo) {
    $stmt = $pdo->query("SELECT posts.content, posts.created_at, users.username FROM posts JOIN users ON posts.user_id=users.id ORDER BY posts.created_at DESC");
    $posts = $stmt->fetchAll();
}
if (!$posts) $posts = [
 ["username"=>"Taylor","content"=>"What is a hobby you have been enjoying lately?","created_at"=>"Today"],
 ["username"=>"Morgan","content"=>"Sharing a little win from this week. I tried something new and had fun!","created_at"=>"Yesterday"],
 ["username"=>"Jamie","content"=>"Any recommendations for relaxing games or creative projects?","created_at"=>"Yesterday"]
];
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Community | AbilityConnect</title><link rel="stylesheet" href="style.css"></head><body>
<header class="site-header"><a class="brand" href="index.php"><span class="brand-mark">A</span> AbilityConnect</a><nav><a href="index.php">Home</a><a class="active" href="community.php">Community</a><?php if(isset($_SESSION["user_id"])): ?><a href="profile.php">My profile</a><a class="nav-button" href="logout.php">Log out</a><?php else: ?><a href="login.php">Log in</a><a class="nav-button" href="register.php">Join us</a><?php endif; ?></nav></header>
<main class="section-wrap page-content"><div class="feed-title"><div><p class="eyebrow">CONNECT WITH OTHERS</p><h1>Community feed</h1><p class="muted">A place to share ideas, questions, and everyday moments.</p></div></div>
<?php if(isset($_SESSION["user_id"])): ?><form class="composer" method="post" action="create_post.php"><label for="content">Share something with the community</label><textarea id="content" name="content" rows="3" maxlength="1000" required placeholder="What's on your mind?"></textarea><div class="composer-bottom"><span class="muted">Be kind and respectful.</span><button class="button button-primary" type="submit">Share post</button></div></form><?php else: ?><div class="notice">Want to join the conversation? <a href="register.php">Create an account</a> or <a href="login.php">log in</a>.</div><?php endif; ?>
<div class="feed-tools"><label for="postSearch">Search posts</label><input id="postSearch" type="search" placeholder="Try gaming, art, hobbies..." aria-label="Search community posts"></div><p id="noPostResults" class="muted" hidden>No posts matched your search.</p><div class="post-list" id="communityPosts"><?php foreach($posts as $post): ?><article class="post-card"><div class="avatar"><?php echo htmlspecialchars(strtoupper(substr($post["username"],0,1))); ?></div><div class="post-content"><div class="post-meta"><strong><?php echo htmlspecialchars($post["username"]); ?></strong><span><?php echo htmlspecialchars($post["created_at"]); ?></span></div><p><?php echo nl2br(htmlspecialchars($post["content"])); ?></p></div></article><?php endforeach; ?></div></main><footer><span>© <?php echo date("Y"); ?> AbilityConnect</span><span>Everyone deserves a place to connect.</span></footer><script src="https://code.jquery.com/jquery-3.7.1.min.js"></script><script src="script.js"></script></body></html>