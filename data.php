<?php
// Shared data helper used by the JSON and XML endpoints.
require_once "config.php";

// Return a small, newest-first set of posts from MySQL.
function getCommunityPosts($pdo) {
    if (!$pdo) return [];
    $query = "SELECT posts.id, users.username, posts.content, posts.created_at
              FROM posts INNER JOIN users ON posts.user_id = users.id
              ORDER BY posts.created_at DESC LIMIT 50";
    return $pdo->query($query)->fetchAll(PDO::FETCH_ASSOC);
}
?>
