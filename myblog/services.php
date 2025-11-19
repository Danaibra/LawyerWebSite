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
        <section class="legal-services">
            <h2>Legal Services</h2>
            <p>Lawyer Ibraeva Asemgul Daniyarovna provides a wide range of legal services to individuals and legal entities. The services include but are not limited to the following:</p>
            <ul>
                <h3>Legal Services in Civil Law</h3>
                    <li><strong>Legal consultation</strong> on civil law issues and finding solutions.</li>
                    <li><strong>Representation in court</strong>, including without client participation.</li>
                    <li><strong>Collection and documentation of evidence</strong> in civil cases.</li>
                    <li><strong>Protection of interests</strong> in commercial, governmental, and public organizations.</li>
                    <li><strong>Drafting of documents</strong>: claims, appeals, contracts, pre-trial claims, etc.</li>
                    <li><strong>Dispute resolution</strong>: pre-trial and judicial, participation in negotiations.</li>
                    <li><strong>Assistance in conflict resolution</strong> with legal support.</li>
                    <li><strong>Flexible service list</strong>, tailored to client needs.</li>
                    <br>
                    <img src="images/civil.jpg" alt="Civil Cases" width="300">
                </li>
                <h3>Legal Services in Criminal Law</h3>
                    <li><strong>Protection of rights</strong> for individuals, witnesses, suspects, and accused persons at all stages of the criminal investigation.</li>
                    <li><strong>Comprehensive legal support</strong> and representation of victims and witnesses in investigative bodies, courts, and the prosecutor's office.</li>
                    <li><strong>Preparation and drafting</strong> of complaints against actions or inactions of investigators, inquiry officers, and other officials.</li>
                    <li><strong>Appealing decisions</strong> of investigators and other officials to supervisory authorities and investigative courts.</li>
                    <li><strong>Drafting petitions and appeals</strong> to higher authorities.</li>
                    <li><strong>Qualified legal protection</strong> against criminal charges.</li>
                    <li><strong>Assistance in understanding legal norms</strong>, drafting necessary documents, and representing clients in court.</li>
                    <li><strong>Appealing court verdicts</strong> and providing further legal support as needed.</li>
                    <br>
                    <img src="images/criminal.jpg" alt="Criminal Cases" width="300">
                </li>
            </ul>
        </section>
    </div>

    <footer>
        <p>&copy; 2025 Assemgul Daniyarovna Lawyer. All rights reserved.</p>
    </footer>

</body>

</html>
