<?php
// backend/create_post.php
session_start();

// Check if the user is logged in and is an admin
if ($_SESSION['role'] != 'admin') {
    // If not an admin, deny access
    echo "You must be an administrator to add posts.";
    exit;
}

// If form is submitted, add the post to the database
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get the title and content from the POST request
    $title = $_POST['title'];
    $content = $_POST['content'];

    try {
        // Include database connection
        require_once 'db.php';

        // Insert new post into the database
        $stmt = $conn->prepare("INSERT INTO posts (title, content, created_at) VALUES (?, ?, NOW())");
        $stmt->bind_param("ss", $title, $content);
        $stmt->execute();

        echo "Post added successfully!";
        // Redirect back to the blog page after successful post creation
        header("Location: ../blog.php");
    } catch (Exception $e) {
        // Handle any errors during the process
        echo "Error: " . $e->getMessage();
    }
}
?>
