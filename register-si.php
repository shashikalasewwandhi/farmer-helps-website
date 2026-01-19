<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "help_farmer";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("සම්බන්ධතාවය අසාර්ථකයි: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name     = $_POST['name'];
    $email    = $_POST['email'];
    $phone    = $_POST['phone'];
    $location = $_POST['location'];
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirmPassword'];

    if ($password !== $confirmPassword) {
        echo "මුරපද නොගැලපේ.";
        exit();
    }

    $sql = "INSERT INTO farmers (name, email, phone, location, password) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $name, $email, $phone, $location, $password);

    if ($stmt->execute()) {
        header("Location: login_si.html");
        exit();
    } else {
        echo "දෝෂයක්: " . $stmt->error;
    }

    $stmt->close();
}
$conn->close();
?>
