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
        <p class="quote">
            "The leading rule for the lawyer, as for the man of every calling, is diligence." – Abraham Lincoln
        </p>
        <section class="services">
            <h2>Legal Services</h2>
            <p>Lawyer Ibraeva Asemgul Daniyarovna has been practicing law in the Astana Bar Association for over 5 years, and has a total legal experience of over 7 years. She annually takes advanced training courses in advocacy, and regularly takes part in international conferences and seminars in the field of jurisprudence.</p>
            <ul class="service-list">
                <li>
                    <a href="services.php#civil" class="service-link">
                        <strong>Civil Cases</strong>
                        <br>
                        <!-- Added the service-image class -->
                        <img class="service-image" src="images/civil.jpg" alt="Civil Cases" width="300">
                    </a>
                </li>
                <li>
                    <a href="services.php#criminal" class="service-link">
                        <strong>Criminal Cases</strong>
                        <br>
                        <!-- Added the service-image class -->
                        <img class="service-image" src="images/criminal.jpg" alt="Criminal Cases" width="300">
                    </a>
                </li>
            </ul>
        </section>
                
        <section class="reviews">
            <h2>Reviews</h2>
            <p><strong>Tomiris Abaeva:</strong> A lawyer is a legal expert who advises, represents clients, and ensures justice. They protect rights, resolve disputes, and provide crucial legal guidance.</p>
            <p><strong>Ainagul Zhenesova:</strong> They were professional, knowledgeable, and truly cared about my case. They kept me informed throughout the process and fought hard to get the best outcome.</p>
            <p><strong>Erke Esmahan:</strong> They were incredibly responsive, patient, and thorough in handling my case. Their expertise and dedication made a stressful situation much easier to navigate.</p>
        </section>

        <section class="blog">
            <h2>Blog</h2>
            <ul class="blog-list">
                <li>
                    <h3>The Importance of Hiring a Lawyer</h3>
                    <p>Navigating legal matters can be complex and overwhelming. A skilled lawyer ensures your rights are protected, provides expert guidance, and represents you in disputes. Whether dealing with contracts, criminal charges, or civil cases, legal professionals help achieve the best outcomes.</p>
                    <a href="blog.php">Read more...</a>
                </li>
                <li>
                    <h3>Understanding Contract Law</h3>
                    <p>Contracts form the foundation of business and personal agreements. A well-drafted contract protects all parties involved, outlining clear terms and responsibilities. Breaching a contract can lead to legal consequences, making it essential to seek legal advice before signing.</p>
                    <a href="blog.php">Read more...</a>
                </li>
            </ul>
        </section>
        

        <section class="contact">
            <h2>Contact Information</h2>
            <div class="contact-info">
                <p><strong>Phone:</strong> +1 (555) 123-4567</p>
                <p><strong>Email:</strong> <a href="mailto:contact@lawfirm.com">contact@lawfirm.com</a></p>
                <p><strong>Instagram:</strong>@lawfirm</p>
                <p><strong>Address:</strong> 123 Legal Street, Astana</p>
            </div>
        </section>
    </div>

    <footer>
        <p>&copy; 2025 Assemgul Daniyarovna Lawyer. All rights reserved.</p>
    </footer>

</body>

</html>
