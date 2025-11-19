<?php
session_start();

try {
    $pdo = new PDO("mysql:host=localhost;dbname=blog", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username LIMIT 1");
    $stmt->execute([':username' => $username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        // Successful login
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role']; 

        header("Location: index.php"); 
        exit;
    } else {
        echo "Incorrect username or password.";
    }
} catch (PDOException $e) {
    echo "Database Error: " . $e->getMessage();
}
?>
