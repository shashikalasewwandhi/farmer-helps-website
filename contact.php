<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "help_farmer";

// Connect
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Handle POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $name = trim($_POST["name"]);
  $email = trim($_POST["email"]);
  $phone = trim($_POST["phone"]);
  $message = trim($_POST["message"]);

  $stmt = $conn->prepare("INSERT INTO messages (name, email, phone, message) VALUES (?, ?, ?, ?)");
  $stmt->bind_param("ssss", $name, $email, $phone, $message);

  if ($stmt->execute()) {
    echo "<script>alert('Your message has been sent successfully!'); window.location.href='farmerDashboard.php';</script>";
  } else {
    echo "<script>alert('Error occurred. Please try again.'); window.history.back();</script>";
  }

  $stmt->close();
}

$conn->close();
?>
