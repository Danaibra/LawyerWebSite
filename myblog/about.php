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

    <div class="main-content">
        <section class="about-me">
            <h2>About Assemgul Daniyarovna</h2>
            
            <p>Lawyer Ibraeva Asemgul Daniyarovna has been practicing law at the Astana Bar Association for over 5 years and has a total legal experience of over 7 years. She annually takes advanced training courses in advocacy and regularly participates in international conferences and seminars in the field of jurisprudence.</p>
    
            <p>Lawyer Ibraeva A.D. provides a wide range of legal assistance covering all areas of law, such as civil, housing, inheritance, family, corporate law, and other property interests. She protects the legal rights and interests of individuals and legal entities in criminal cases.</p>
    
            <p>Lawyer Ibraeva A.D. has successfully supported and represented clients in court, satisfying claims in 90% of cases, and resolving conflict situations before trial. You can be sure that your issue will be resolved in your favor and interests.</p>
        
            <img src="images/lawyer.jpg" alt="Assemgul Daniyarovna" class="lawyer-photo">

        </section>
    </div>
    

    <footer>
        <p>&copy; 2025 Assemgul Daniyarovna Lawyer. All rights reserved.</p>
    </footer>

</body>

</html>
