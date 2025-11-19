<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Assemgul Daniyarovna</title>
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
            <li><a href="services.html">Legal Services</a></li>
            <li><a href="about.html">About Me</a></li>
            <li><a href="reviews.php">Reviews</a></li>
            <li><a href="blog.php">Blog</a></li>
            <li><a href="contact.php">Contacts</a></li>
        </ul>
    </nav>

    <div class="login-container">
        <div class="login-form">
            <h2>Login</h2>
            <form action="login_process.php" method="POST">
                <input type="text" name="username" placeholder="Username" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit">Login</button>
            </form>
        </div>

        <div class="register-link">
            <p>Don't have an account? <a href="register.php">Register here</a></p>
        </div>
    </div>

    <footer>
        <p>&copy; 2025 Assemgul Daniyarovna Lawyer. All rights reserved.</p>
    </footer>

</body>
</html>
