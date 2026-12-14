<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>XML Feed | AbilityConnect</title><link rel="stylesheet" href="style.css"></head><body>
<header class="site-header"><a class="brand" href="index.php"><span class="brand-mark">A</span> AbilityConnect</a><nav aria-label="Main navigation"><a href="index.php">Home</a><a href="community.php">Community</a><a href="json.php">JSON</a><a class="active" href="xml.php">XML</a><a href="graphic_kudos.php">Projects</a></nav></header>
<main class="section-wrap page-content"><p class="eyebrow">DATA PAGE</p><h1>Community posts in XML</h1><p class="muted">This page loads the XML feed from PHP and displays its post entries.</p><div id="xmlStatus" class="notice" role="status">Loading posts...</div><div id="xmlPosts" class="post-list"></div><p><a href="posts_xml.php">View raw XML data</a></p></main>
<script>
// Request XML from PHP and use DOMParser to read each post element.
fetch("posts_xml.php").then(response => { if (!response.ok) throw new Error("Request failed"); return response.text(); })
.then(source => {
  const xml = new DOMParser().parseFromString(source, "application/xml");
  if (xml.querySelector("parsererror")) throw new Error("Invalid XML");
  const posts = Array.from(xml.querySelectorAll("post"));
  document.getElementById("xmlStatus").textContent = posts.length ? "XML posts loaded successfully." : "No database posts yet.";
  posts.forEach(post => {
    const card = document.createElement("article"); card.className = "post-card";
    const body = document.createElement("div"); body.className = "post-content";
    const author = document.createElement("strong"); author.textContent = post.querySelector("username")?.textContent || "Member";
    const content = document.createElement("p"); content.textContent = post.querySelector("content")?.textContent || "";
    const date = document.createElement("small"); date.textContent = post.querySelector("created_at")?.textContent || "";
    body.append(author, date, content); card.append(body); document.getElementById("xmlPosts").append(card);
  });
}).catch(() => { document.getElementById("xmlStatus").textContent = "The XML feed could not be loaded. Check the database connection."; });
</script></body></html>
