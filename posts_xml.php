<?php
// XML data endpoint: return the same community feed as the JSON endpoint.
require_once "data.php";
header("Content-Type: application/xml; charset=utf-8");

// Escape special XML characters so user-entered post text stays valid XML.
function xmlValue($value) {
    return htmlspecialchars((string)$value, ENT_XML1 | ENT_COMPAT, "UTF-8");
}

$output = '<?xml version="1.0" encoding="UTF-8"?>' . "\n<community>\n";
try {
    foreach (getCommunityPosts($pdo) as $post) {
        $output .= "  <post>\n";
        $output .= "    <id>" . xmlValue($post["id"]) . "</id>\n";
        $output .= "    <username>" . xmlValue($post["username"]) . "</username>\n";
        $output .= "    <content>" . xmlValue($post["content"]) . "</content>\n";
        $output .= "    <created_at>" . xmlValue($post["created_at"]) . "</created_at>\n";
        $output .= "  </post>\n";
    }
} catch (Throwable $error) {
    $output .= "  <error>Unable to load posts.</error>\n";
}
$output .= "</community>\n";
echo $output;
?>
