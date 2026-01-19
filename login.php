<?php
session_start();

// Database connection parameters
$host = 'localhost';
$db   = 'help_farmer';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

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
$role = $_POST['role'] ?? '';
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

// Input validation
if (empty($role) || empty($email) || empty($password)) {
    die("Please fill all fields.");
}

// Whitelist role-based table
$table = ($role === 'admin') ? 'admins' : 'farmers';

// Prepare query - we search by email only
$sql = "SELECT * FROM $table WHERE email = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$email]);
$user = $stmt->fetch();

if ($user) {
    // Now validate password manually
    if ($user['password'] === $password) {
        $_SESSION['user'] = $user;
        $_SESSION['role'] = $role;

        $redirect = $role === 'admin' ? 'adminDashboard.html' : 'farmerDashboard.php';
        header("Location: $redirect");
        exit;
    } else {
        // Wrong password
        echo "<script>alert('Invalid password.'); window.location.href = 'login.html';</script>";
        exit;
    }
} else {
    // Email not found
    echo "<script>alert('Email not found.'); window.location.href = 'login.html';</script>";
    exit;
}
?>
