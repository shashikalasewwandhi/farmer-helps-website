<?php
session_start();
$pdo = new PDO("mysql:host=localhost;dbname=help_farmer;charset=utf8mb4", 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
]);

$currentUserId = $_SESSION['user']['id'];

$messages = $pdo->query("
    SELECT m.*, f.name 
    FROM messagesf m 
    JOIN farmers f ON m.farmer_id = f.id 
    ORDER BY m.created_at ASC
")->fetchAll();

foreach ($messages as $msg) {
    $isOwnMessage = $msg['farmer_id'] == $currentUserId;
    $alignClass = $isOwnMessage ? 'my-message' : 'other-message';

    echo "<div class='message $alignClass'>";
    echo "<strong>" . htmlspecialchars($msg['name']) . ":</strong> ";
    echo nl2br(htmlspecialchars($msg['message']));
    
    if (!empty($msg['image']) && file_exists(__DIR__ . "/uploads/" . $msg['image'])) {
        echo "<img src='uploads/" . htmlspecialchars($msg['image']) . "' alt='Image'>";
    }

    echo "</div>";
}
?>
