<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>JSON Feed | AbilityConnect</title><link rel="stylesheet" href="style.css"></head><body>
<header class="site-header"><a class="brand" href="index.php"><span class="brand-mark">A</span> AbilityConnect</a><nav aria-label="Main navigation"><a href="index.php">Home</a><a href="community.php">Community</a><a class="active" href="json.php">JSON</a><a href="xml.php">XML</a><a href="graphic_kudos.php">Projects</a></nav></header>
<main class="section-wrap page-content"><p class="eyebrow">DATA PAGE</p><h1>Community posts in JSON</h1><p class="muted">This page uses JavaScript to request the JSON endpoint and display the latest posts.</p><div id="jsonStatus" class="notice" role="status">Loading posts...</div><div id="jsonPosts" class="post-list"></div><p><a href="posts_json.php">View raw JSON data</a></p></main>
<script>
// Fetch the JSON data from the PHP endpoint and create safe text-only post cards.
fetch("posts_json.php").then(response => { if (!response.ok) throw new Error("Request failed"); return response.json(); })
.then(data => {
  const container = document.getElementById("jsonPosts");
  document.getElementById("jsonStatus").textContent = data.posts.length ? "Posts loaded successfully." : "No database posts yet. Create an account and share the first post.";
  data.posts.forEach(post => {
    const card = document.createElement("article"); card.className = "post-card";
    const body = document.createElement("div"); body.className = "post-content";
    const author = document.createElement("strong"); author.textContent = post.username;
    const content = document.createElement("p"); content.textContent = post.content;
    const date = document.createElement("small"); date.textContent = post.created_at;
    body.append(author, date, content); card.append(body); container.append(card);
  });
}).catch(() => { document.getElementById("jsonStatus").textContent = "The JSON feed could not be loaded. Check the database connection."; });
</script></body></html>
