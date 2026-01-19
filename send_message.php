<?php
session_start();
if (!isset($_SESSION['user'])) exit;

$farmer_id = $_SESSION['user']['id'];
$message = $_POST['message'] ?? '';
$image = null;

if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === 0) {
    $filename = uniqid() . '_' . basename($_FILES['image']['name']);
    $targetPath = __DIR__ . '/uploads/' . $filename;

    if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
        $image = $filename;
    }
}

$pdo = new PDO("mysql:host=localhost;dbname=help_farmer;charset=utf8mb4", 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
]);

$stmt = $pdo->prepare("INSERT INTO messagesf (farmer_id, message, image) VALUES (?, ?, ?)");
$stmt->execute([$farmer_id, $message, $image]);
?>
