<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "help_farmer";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("සම්බන්ධතාවය අසාර්ථකයි: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'] ?? '';
    $passwordInput = $_POST['password'] ?? '';

    $stmt = $conn->prepare("SELECT * FROM farmers WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if ($passwordInput === $user['password']) {
            $_SESSION['user'] = $user;
            header("Location: farmerDashboard.php");
            exit();
        } else {
            echo "<script>alert('මුරපදය වැරදියි.'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('පරිශීලකයෙක් හමු නොවිනි.'); window.history.back();</script>";
    }
}
$conn->close();
?>
