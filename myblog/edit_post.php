<?php
session_start();
require_once 'backend/db.php';

// Check if user is admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo "Access denied.";
    exit;
}

// Get post ID from URL
if (!isset($_GET['id'])) {
    echo "No post selected.";
    exit;
}

$post_id = intval($_GET['id']);

// Fetch post data
$stmt = $conn->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->bind_param("i", $post_id);
$stmt->execute();
$result = $stmt->get_result();
$post = $result->fetch_assoc();

if (!$post) {
    echo "Post not found.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Post</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<h1>Edit Post</h1>

<form action="backend/update_post.php" method="POST">
    <input type="hidden" name="id" value="<?php echo $post['id']; ?>">

    <label for="title">Title:</label><br>
    <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($post['title']); ?>" style="width: 100%;" required><br><br>

    <label for="content">Content:</label><br>
    <textarea id="content" name="content" rows="10" style="width: 100%;" required><?php echo htmlspecialchars($post['content']); ?></textarea><br><br>

    <button type="submit" name="save">Save Changes</button>
    <a href="blog.php" class="button">Cancel</a>
    <a href="backend/delete_post.php?id=<?php echo $post['id']; ?>" class="button" style="background-color: red;">Delete Post</a>
</form>

</body>
</html>
