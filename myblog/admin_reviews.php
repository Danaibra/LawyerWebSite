<?php
session_start();

// Check if the user is logged in and has admin privileges
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');  // Redirect to login if not an admin
    exit();
}

$success = false;
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        // Database connection
        $pdo = new PDO("mysql:host=localhost;dbname=blog", "root", "");
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Handle update of review status
        if (isset($_POST['approve'])) {
            $stmt = $pdo->prepare("UPDATE reviews SET status='approved' WHERE id=:id");
            $stmt->execute([':id' => $_POST['approve']]);
            $success = true;
        } elseif (isset($_POST['reject'])) {
            $stmt = $pdo->prepare("UPDATE reviews SET status='rejected' WHERE id=:id");
            $stmt->execute([':id' => $_POST['reject']]);
            $success = true;
        } elseif (isset($_POST['delete'])) {
            $stmt = $pdo->prepare("DELETE FROM reviews WHERE id=:id");
            $stmt->execute([':id' => $_POST['delete']]);
            $success = true;
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | Manage Reviews</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>

    <header>
        <h1>Admin Panel - Manage Reviews</h1>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h2>All Reviews</h2>

        <?php if ($success) { ?>
            <p class="success-message">Review status updated successfully!</p>
        <?php } ?>

        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Review</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                try {
                    // Fetch all reviews for admin moderation
                    $pdo = new PDO("mysql:host=localhost;dbname=blog", "root", "");
                    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                    $reviews = $pdo->query("SELECT * FROM reviews ORDER BY created_at DESC");

                    foreach ($reviews as $review) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($review['name']) . "</td>";
                        echo "<td>" . htmlspecialchars($review['review']) . "</td>";
                        echo "<td>" . htmlspecialchars($review['status']) . "</td>";
                        echo "<td>";
                        
                        // Display action buttons based on the review status
                        if ($review['status'] == 'pending') {
                            echo "<form method='POST' style='display:inline;'>
                                    <button type='submit' name='approve' value='{$review['id']}'>Approve</button>
                                  </form>";
                            echo "<form method='POST' style='display:inline;'>
                                    <button type='submit' name='reject' value='{$review['id']}'>Reject</button>
                                  </form>";
                        }
                        // Allow deletion of rejected or approved reviews
                        echo "<form method='POST' style='display:inline;'>
                                <button type='submit' name='delete' value='{$review['id']}'>Delete</button>
                              </form>";
                        echo "</td>";
                        echo "</tr>";
                    }
                } catch (PDOException $e) {
                    echo "Error: " . $e->getMessage();
                }
                ?>
            </tbody>
        </table>
    </main>

    <footer>
        <p>&copy; 2025 Assemgul Daniyarovna Lawyer. All rights reserved.</p>
    </footer>

</body>

</html>
