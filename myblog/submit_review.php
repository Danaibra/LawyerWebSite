<?php
// submit_review.php

$pdo = new PDO("mysql:host=localhost;dbname=your_db_name", "your_user", "your_pass");

$name = htmlspecialchars($_POST['name']);
$telephone = htmlspecialchars($_POST['telephone']);
$email = htmlspecialchars($_POST['email']);
$review = htmlspecialchars($_POST['review']);

$stmt = $pdo->prepare("INSERT INTO reviews (name, telephone, email, review, status) VALUES (?, ?, ?, ?, 'pending')");
$stmt->execute([$name, $telephone, $email, $review]);

echo "Thank you! Your review has been sent and will be published after verification.";
?>
