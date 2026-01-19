<?php
// Database connection parameters
$host = 'localhost';
$db   = 'help_farmer';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

// Set up DSN and connect using PDO
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Get POST data
$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$phone = $_POST['phone'] ?? '';
$location = $_POST['location'] ?? '';
$password = $_POST['password'] ?? '';
$confirmPassword = $_POST['confirmPassword'] ?? '';

// Basic password confirmation check
if ($password !== $confirmPassword) {
    die("Passwords do not match!");
}

// Insert into database
$sql = "INSERT INTO farmers (name, email, phone, location, password) VALUES (?, ?, ?, ?, ?)";
$stmt = $pdo->prepare($sql);

try {
    $stmt->execute([$name, $email, $phone, $location, $password]);
    echo "Registration successful! <a href='login.html'>Login here</a>";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>

