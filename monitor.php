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

$search = isset($_GET['search']) ? trim($_GET['search']) : '';

if ($search !== '') {
  $stmt = $conn->prepare("SELECT * FROM farmers WHERE name LIKE ? OR email LIKE ? OR phone LIKE ? OR location LIKE ? ORDER BY id DESC");
  $param = "%" . $search . "%";
  $stmt->bind_param("ssss", $param, $param, $param, $param);
} else {
  $stmt = $conn->prepare("SELECT * FROM farmers ORDER BY id DESC");
}

$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Monitor Users | Admin Panel</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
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

    form {
      text-align: center;
      margin-bottom: 20px;
    }

    form input {
      padding: 10px;
      width: 300px;
      max-width: 80%;
      border: 1px solid #ccc;
      border-radius: 5px;
    }

    form button {
      padding: 10px 16px;
      background-color: #4caf50;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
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
  Monitor Users - Farmer Helps Admin
</header>

<nav>
  <a href="adminDashboard.html"><i class="fas fa-home"></i> Dashboard</a>
  
  <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
</nav>

<div class="container">
  <h2>View Registered Farmer Details</h2>

  <form method="GET" action="monitor.php">
    <input type="text" name="search" placeholder="Search by name, email, phone, or location" value="<?= htmlspecialchars($search) ?>" />
    <button type="submit">Search</button>
  </form>

  <table>
    <tr>
      <th>Name</th>
      <th>Email</th>
      <th>Phone</th>
      <th>Location</th>
      <th>Password</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
      <td><?= htmlspecialchars($row['name'] ?? '') ?></td>
      <td><?= htmlspecialchars($row['email'] ?? '') ?></td>
      <td><?= htmlspecialchars($row['phone'] ?? '') ?></td>
      <td><?= htmlspecialchars($row['location'] ?? '') ?></td>
      <td><?= htmlspecialchars($row['password'] ?? '') ?></td>
    </tr>
    <?php endwhile; ?>
  </table>
</div>

<div class="footer">
  &copy; 2025 Farmer Helps | Admin Panel
</div>

</body>
</html>
<?php
$stmt->close();
$conn->close();
?>
