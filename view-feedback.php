<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "help_farmer";

// Connect to DB
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SELECT * FROM messages ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>View Feedback | Admin Panel</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      margin: 0;
      background: #f3fcf5;
    }

    header {
      background-color: #388e3c;
      color: white;
      text-align: center;
      padding: 20px;
      font-size: 24px;
    }

    nav {
      background-color: #2e7d32;
      padding: 10px;
      display: flex;
      justify-content: center;
      gap: 25px;
    }

    nav a {
      color: white;
      text-decoration: none;
      font-size: 16px;
      padding: 8px 14px;
      border-radius: 4px;
    }

    nav a:hover {
      background-color: #66bb6a;
    }


    .container {
      max-width: 1000px;
      margin: 30px auto;
      padding: 20px;
      background: #fff;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    h2 {
      color: #2e7d32;
      margin-bottom: 20px;
      text-align: center;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    th, td {
      border: 1px solid #ccc;
      padding: 12px;
      text-align: left;
    }

    th {
      background: #e8f5e9;
      color: #2e7d32;
    }

    tr:nth-child(even) {
      background-color: #f9f9f9;
    }

    .footer {
      text-align: center;
      font-size: 14px;
      padding: 20px;
      background: #e8f5e9;
      color: #555;
      margin-top: 40px;
    }
  </style>
</head>
<body>

<header>
  View Feedback - Farmer Helps Admin
</header>

<nav>
  <a href="adminDashboard.html"><i class="fas fa-home"></i> Dashboard</a>
  
  <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
</nav>

<div class="container">
  <h2>📬 Messages from Users</h2>
  <table>
    <tr>
      <th>Name</th>
      <th>Email</th>
      <th>Phone</th>
      <th>Message</th>
      <th>Date</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
      <td><?= htmlspecialchars($row['name']) ?></td>
      <td><?= htmlspecialchars($row['email']) ?></td>
      <td><?= htmlspecialchars($row['phone']) ?></td>
      <td><?= nl2br(htmlspecialchars($row['message'])) ?></td>
      <td><?= $row['created_at'] ?></td>
    </tr>
    <?php endwhile; ?>
  </table>
</div>

<div class="footer">
  &copy; 2025 Farmer Helps | Admin Panel
</div>

</body>
</html>

<?php $conn->close(); ?>
