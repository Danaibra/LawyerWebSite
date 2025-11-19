<?php
session_start(); 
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

    <div class="contact-container">

        <!-- Contact Information -->
        <section class="contact-info">
            <h2>Contact Information</h2>
            <p><strong>Phone:</strong> +1 (555) 123-4567</p>
            <p><strong>Email:</strong> <a href="mailto:contact@lawfirm.com">contact@lawfirm.com</a></p>
            <p><strong>Social:</strong> <a href="https://twitter.com/lawfirm" target="_blank">@lawfirm</a></p>
            <p><strong>Address:</strong> 123 Legal Street, Astana <p>
        </section>


    </div>

    <footer>
        <p>&copy; 2025 Assemgul Daniyarovna Lawyer. All rights reserved.</p>
    </footer>

</body>

</html>
