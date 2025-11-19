<?php
try {
    $pdo = new PDO("mysql:host=localhost;dbname=blog", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Password encryption

    $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (:username, :password)");
    $stmt->execute([
        ':username' => $username,
        ':password' => $password
    ]);

    echo "Registration successful! <a href='login.php'>Login now</a>";
} catch (PDOException $e) {
    echo "Database Error: " . $e->getMessage();
}
?>
