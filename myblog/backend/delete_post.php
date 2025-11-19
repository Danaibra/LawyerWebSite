<?php
session_start();
require_once 'db.php';

// Check if user is admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo "Access denied.";
    exit;
}

if (isset($_GET['id'])) {
    $post_id = intval($_GET['id']);

    $stmt = $conn->prepare("DELETE FROM posts WHERE id = ?");
    $stmt->bind_param("i", $post_id);

    if ($stmt->execute()) {
        header("Location: ../blog.php");
        exit;
    } else {
        echo "Failed to delete post.";
    }
} else {
    echo "No post ID specified.";
}
?>
