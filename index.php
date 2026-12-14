<?php
// Homepage: show the latest community posts from the database.
session_start();
require_once "config.php";

$posts = [];
if ($pdo) {
    try {
        $statement = $pdo->query(
            "SELECT posts.id, posts.content, posts.created_at, users.username
             FROM posts JOIN users ON posts.user_id = users.id
             ORDER BY posts.created_at DESC LIMIT 10"
        );
        $posts = $statement->fetchAll();
    } catch (PDOException $error) {
        $posts = [];
    }
}

// Sample content keeps the homepage useful before the database is configured.
if (!$posts) {
    $posts = [
        ["username" => "Taylor", "content" => "I found a great local art group this week. What hobbies is everyone enjoying?", "created_at" => "Today"],
        ["username" => "Morgan", "content" => "Small reminder: it is okay to take breaks and go at your own pace.", "created_at" => "Yesterday"],
        ["username" => "Jamie", "content" => "Looking to meet people who enjoy games, music, and creative projects!", "created_at" => "Yesterday"]
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AbilityConnect | Find your community</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="site-header">
    <a class="brand" href="index.php"><span class="brand-mark">A</span> AbilityConnect</a>
    <nav aria-label="Main navigation">
        <a class="active" href="index.php">Home</a>
        <a href="community.php">Community</a>
        <a href="json.php">JSON</a>
        <a href="xml.php">XML</a>
        <a href="graphic_kudos.php">Projects</a>
        <?php if (!empty($_SESSION["user_id"])): ?>
            <a href="profile.php">My profile</a>
            <a class="nav-button" href="logout.php">Log out</a>
        <?php else: ?>
            <a href="login.php">Log in</a>
            <a class="nav-button" href="register.php">Join us</a>
        <?php endif; ?>
    </nav>
</header>

<main>
    <div class="access-tools" aria-label="Accessibility settings"><span>Display:</span><button type="button" id="textSmaller" aria-label="Decrease text size">A−</button><button type="button" id="textLarger" aria-label="Increase text size">A+</button><button type="button" id="contrastToggle" aria-pressed="false">High contrast</button></div>
    <section class="hero">
        <div class="hero-copy">
            <p class="eyebrow">WELCOME TO MY PROJECT</p>
            <h1>Welcome to <span>AbilityConnect</span></h1>
            <p class="hero-description">AbilityConnect is a place where people can share posts, talk about their interests, and meet others. I wanted to make the website simple to use and include a few accessibility settings.</p>
            <div class="hero-actions">
                <a class="button button-primary" href="register.php">Create an account</a>
                <a class="button button-light" href="community.php">Explore community</a>
            </div>
        </div>
    </section>

    <section class="features section-wrap">
        <div class="section-heading">
            <p class="eyebrow">ABOUT THE WEBSITE</p>
            <h2>What can you do here?</h2>
            <p>These are some of the main things I wanted the website to include.</p>
        </div>
        <div class="feature-grid">
            <article class="feature-card"><div class="feature-icon lavender">♡</div><h3>Meet new people</h3><p>Connect with people who share your interests and experiences.</p></article>
            <article class="feature-card"><div class="feature-icon peach">✎</div><h3>Share your thoughts</h3><p>Post updates, ask questions, and join the conversation.</p></article>
            <article class="feature-card"><div class="feature-icon mint">◎</div><h3>Find your community</h3><p>Explore topics and discover groups that feel right for you.</p></article>
        </div>
    </section>

    <section class="feed-preview section-wrap">
        <div class="feed-title">
            <div><p class="eyebrow">COMMUNITY POSTS</p><h2>Recent posts</h2></div>
            <a class="text-link" href="community.php">See all posts →</a>
        </div>
        <div class="post-list">
            <?php foreach ($posts as $post): ?>
                <article class="post-card">
                    <div class="avatar"><?php echo htmlspecialchars(strtoupper(substr($post["username"], 0, 1))); ?></div>
                    <div class="post-content">
                        <div class="post-meta"><strong><?php echo htmlspecialchars($post["username"]); ?></strong><span><?php echo htmlspecialchars($post["created_at"]); ?></span></div>
                        <p><?php echo nl2br(htmlspecialchars($post["content"])); ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="join-banner section-wrap">
        <div><p class="eyebrow">GET STARTED</p><h2>Join the community and share a post.</h2></div>
        <a class="button button-primary" href="register.php">Join AbilityConnect</a>
    </section>
</main>
<footer><span>© <?php echo date("Y"); ?> AbilityConnect</span><span>A student website project.</span></footer>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="script.js"></script>
</body>
</html>