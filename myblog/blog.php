
<?php
require_once 'backend/db.php';
session_start();  // Start session to access user data

// Get the current user's role from the session
$user_role = isset($_SESSION['role']) ? $_SESSION['role'] : null;

// Query to fetch posts from the database
$result = $conn->query("SELECT * FROM posts ORDER BY created_at DESC");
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
            <li><a href="services.php">Legal services</a></li>
            <li><a href="reviews.php">Reviews</a></li>
            <li><a href="blog.php">Blog</a></li>
            <li><a href="contact.php">Contacts</a></li>
            <?php if (isset($_SESSION['username'])) { ?>
                <!-- If user is logged in, show the Logout button -->
                <li><a href="logout.php" class="logout-btn">Logout</a></li>
            <?php } else { ?>
                <!-- If user is not logged in, show the Login button -->
                <li><a href="login.php">Login</a></li>
            <?php } ?>
        </ul>
    </nav>

    <div class="main-content">
        <section class="blog-post">
            <h2>The Importance of Hiring a Lawyer</h2>
            <p>In today’s complex legal landscape, having a skilled lawyer by your side is crucial. Whether you are facing a lawsuit, drafting a contract, or dealing with a criminal charge, legal matters require expertise and careful handling. Many people assume they can handle legal issues on their own, but without professional guidance, they risk making costly mistakes.</p>
            <p>A lawyer provides expert legal advice, ensuring that your rights are protected and that you fully understand your legal situation. They can negotiate on your behalf, represent you in court, and help you navigate complicated laws and procedures. A good lawyer not only defends you in disputes but also prevents legal problems before they arise.</p>
            <p>For instance, in business dealings, an attorney ensures that contracts are clear, fair, and legally binding. In personal matters, such as estate planning or divorce, they provide essential support and guidance. Even in criminal cases, an experienced lawyer can mean the difference between conviction and acquittal.</p>
            <p>Ultimately, hiring a lawyer is an investment in your legal security. Whether for personal or professional reasons, having a knowledgeable legal expert on your side can save time, money, and stress.</p>
        </section>

        <section class="blog-post">
           <h2>Understanding Contract Law</h2>
            <p>Contracts play a fundamental role in business and personal transactions. Whether you are signing a lease, purchasing property, or entering into a business agreement, contracts define the rights and responsibilities of each party involved. However, not all contracts are created equal, and misunderstanding their terms can lead to legal disputes.</p>
            <p>A legally binding contract must include an offer, acceptance, and consideration (something of value exchanged between the parties). It should also clearly define the obligations of each party to prevent misinterpretation. When contracts lack clarity, disputes can arise, leading to financial losses or even lawsuits.</p>
            <p>Contract breaches occur when one party fails to fulfill its obligations. Depending on the severity of the breach, legal consequences can range from monetary damages to contract termination. Seeking legal counsel before signing a contract can help prevent such issues, ensuring that all terms are fair and enforceable.</p>
            <p>Whether you are dealing with employment agreements, service contracts, or real estate transactions, understanding contract law is essential. A lawyer can review or draft contracts to protect your interests, ensuring that you enter agreements with full legal awareness.</p>
        </section>

        <section class="blog-posts">
            <?php
// Check if there are any posts to display
if ($result->num_rows > 0) {
    // Display each post
    while ($row = $result->fetch_assoc()) {
        echo "<div class='blog-post'>";
        echo "<h2>" . htmlspecialchars($row['title']) . "</h2>";
        echo "<p>" . nl2br(htmlspecialchars($row['content'])) . "</p>";
        
        
        if ($user_role == 'admin') {
            echo "<a href='edit_post.php?id=" . $row['id'] . "' class='edit-btn'>Edit</a>";
        }
        
        echo "</div>";
    }
} else {
    // If no posts are available
    echo "<p>No posts yet.</p>";
}
?>

        </section>

        <!-- Display post creation form only for admins -->
        <?php if ($user_role == 'admin') { ?>
            <section class="blog-form">
                <h2>Add a New Post</h2>
                <form action="backend/create_post.php" method="POST">
                    <label for="title">Title:</label><br>
                    <input type="text" id="title" name="title" required><br><br>

                    <label for="content">Content:</label><br>
                    <textarea id="content" name="content" rows="6" required></textarea><br><br>

                    <button type="submit">Publish</button>
                </form>
            </section>
        <?php } else { ?>
            <!-- Message for non-admin users -->
            <p>You must be an administrator to add a new post.</p>
        <?php } ?>
    </div>
   
    <footer>
        <p>&copy; 2025 Assemgul Daniyarovna Lawyer. All rights reserved.</p>
    </footer>

</body>

</html>
