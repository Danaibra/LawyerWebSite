<?php
session_start(); 

$success = false;
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Check if the user is logged in before allowing review submission
    if (!isset($_SESSION['username'])) {
        echo "You must be logged in to submit a review.";  // Message if user is not logged in
    } else {
        try {
            // Establish database connection
            $pdo = new PDO("mysql:host=localhost;dbname=blog", "root", "");
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Sanitize input data to prevent XSS and SQL injection
            $name = htmlspecialchars($_POST['name']);
            $telephone = htmlspecialchars($_POST['telephone']);
            $email = htmlspecialchars($_POST['email']);
            $review = htmlspecialchars($_POST['review']);

            // Insert review into the database with 'pending' status
            $stmt = $pdo->prepare("INSERT INTO reviews (name, telephone, email, review, status, created_at) VALUES (:name, :telephone, :email, :review, 'pending', NOW())");

            // Execute the prepared statement
            $stmt->execute([
                ':name' => $name,
                ':telephone' => $telephone,
                ':email' => $email,
                ':review' => $review
            ]);

            $success = true; // Set success flag if review is submitted
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();  // Catch database errors
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <!-- SEO Optimization -->
    <title>Experienced Lawyer | Assemgul Daniyarovna | Legal Services</title>
    <meta name="description" content="Experienced lawyer Assemgul Daniyarovna offers legal services in criminal and civil cases in Astana. Contact for legal advice and representation.">
    <meta name="keywords" content="lawyer, legal services, criminal cases, civil cases, Astana lawyer, legal advice, legal representation">

    <link rel="stylesheet" href="styles.css">
</head>

<body>

    <header>
        <div class="header-container">
            <img src="images/logo.png" alt="Lawyer Logo" class="logo">
            <h1>Assemgul Daniyarovna Lawyer</h1>
        </div>
    </header>

    <nav>
    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="about.php">About Me</a></li>
        <li><a href="services.php">Legal Services</a></li>
        <li><a href="reviews.php">Reviews</a></li>
        <li><a href="blog.php">Blog</a></li>
        <li><a href="contact.php">Contacts</a></li>

        <?php if (isset($_SESSION['username'])) { ?>
            <!-- Show logout button if user is logged in -->
            <li><a href="logout.php" class="logout-btn">Logout</a></li>
            
            <?php if ($_SESSION['role'] === 'admin') { ?>
                <!-- Show Manage Reviews link if user is an admin -->
                <li><a href="admin_reviews.php">Manage Reviews</a></li>
            <?php } ?>
        <?php } else { ?>
            <!-- Show login button if user is not logged in -->
            <li><a href="login.php">Login</a></li>
        <?php } ?>
    </ul>
</nav>


    <div class="main-content">
        <section class="reviews-section">
            <h2>Client Reviews</h2>

            <?php
            try {
                // Fetch approved reviews from the database
                $pdo = new PDO("mysql:host=localhost;dbname=blog", "root", "");
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                $reviews = $pdo->query("SELECT name, review FROM reviews WHERE status='approved' ORDER BY created_at DESC");

                // Loop through and display the reviews
                foreach ($reviews as $review) {
                    echo "<div class='review'><p><strong>{$review['name']}:</strong> {$review['review']}</p></div>";
                }
            } catch (PDOException $e) {
                echo "Error: " . $e->getMessage();  // Catch any errors while fetching reviews
            }
            ?>
        </section>
    </div>

    <!-- Add Your Review Section -->
    <?php if (isset($_SESSION['username'])) { ?>
        <!-- Show review form if user is logged in -->
        <section class="review-form">
            <h3>Write Your Review</h3>
            <form action="reviews.php" method="POST">
                <input type="text" name="name" placeholder="Your Name" required><br>
                <input type="tel" name="telephone" placeholder="Your Telephone" required><br>
                <input type="email" name="email" placeholder="Your Email" required><br>
                <textarea name="review" rows="5" placeholder="Your Review" required></textarea><br>
                <button type="submit">Send</button>
            </form>
        </section>
    <?php } else { ?>
        <!-- Display message if user is not logged in -->
        <section class="review-form">
            <h3>You must be logged in to write a review.</h3>
        </section>
    <?php } ?>

    <!-- Success Message after review submission -->
    <?php if ($success) { ?>
        <div class="success-message">
            <p>Your review has been successfully submitted! Awaiting moderation.</p>
        </div>
    <?php } ?>

    <footer>
        <p>&copy; 2025 Assemgul Daniyarovna Lawyer. All rights reserved.</p>
    </footer>

</body>

</html>
