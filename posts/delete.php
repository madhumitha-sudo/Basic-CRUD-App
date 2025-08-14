<?php
require_once '../includes/functions.php';

// Require login to delete posts
requireLogin();

$post_id = (int)($_GET['id'] ?? 0);

if ($post_id <= 0) {
    setFlashMessage('error', 'Invalid post ID.');
    header('Location: ../index.php');
    exit();
}

$db = new Database();
$post = $db->fetch("SELECT * FROM posts WHERE id = ? AND user_id = ?", [$post_id, getCurrentUserId()]);

if (!$post) {
    setFlashMessage('error', 'Post not found or you do not have permission to delete it.');
    header('Location: ../index.php');
    exit();
}

// Delete the post
try {
    $db->query("DELETE FROM posts WHERE id = ? AND user_id = ?", [$post_id, getCurrentUserId()]);
    setFlashMessage('success', 'Post deleted successfully!');
} catch (Exception $e) {
    setFlashMessage('error', 'Failed to delete post. Please try again.');
}

header('Location: ../index.php');
exit();
?>
