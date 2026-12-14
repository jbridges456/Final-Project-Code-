<?php
// JSON data endpoint: other pages can request community posts from this file.
require_once "data.php";
header("Content-Type: application/json; charset=utf-8");
try {
    echo json_encode(["success" => true, "posts" => getCommunityPosts($pdo)], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
} catch (Throwable $error) {
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "Unable to load posts."]);
}
?>
