<?php
// Database connection
$conn = new mysqli('localhost', 'root', '', 'help_farmer');

// Fetch economic centers and vegetables
$centers = $conn->query("SELECT * FROM economic_centers");
$vegetables = $conn->query("SELECT * FROM vegetables");

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add'])) {
        // Add new price
        $center_id = $_POST['center_id'];
        $vegetable_id = $_POST['vegetable_id'];
        $price = $_POST['price'];
        $date = $_POST['date'];
        $stmt = $conn->prepare("INSERT INTO market_prices (center_id, vegetable_id, price, date) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iids", $center_id, $vegetable_id, $price, $date);
        $stmt->execute();
    } elseif (isset($_POST['update'])) {
        // Update price
        $id = $_POST['id'];
        $price = $_POST['price'];
        $date = $_POST['date'];
        $stmt = $conn->prepare("UPDATE market_prices SET price = ?, date = ? WHERE id = ?");
        $stmt->bind_param("dsi", $price, $date, $id);
        $stmt->execute();
    } elseif (isset($_POST['delete'])) {
        // Delete price
        $id = $_POST['id'];
        $stmt = $conn->prepare("DELETE FROM market_prices WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }
}

// Fetch all market prices
$prices = $conn->query("SELECT mp.id, ec.name AS center, v.name AS vegetable, mp.price, mp.date FROM market_prices mp JOIN economic_centers ec ON mp.center_id = ec.id JOIN vegetables v ON mp.vegetable_id = v.id");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Market Prices</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

    <style>
  body {
    font-family: 'Poppins', sans-serif;
    margin: 0;
    
    background-color: #f4fff8;
    color: #2e7d32;
    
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
      max-width: 600px;
      margin: 30px auto;
      padding: 30px;
      background: #fff;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

  h1{
    text-align: center;
    color: #2e7d32;
  }

  form {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 10px;
    margin-bottom: 30px;
  }

  select, input[type="number"], input[type="date"] {
    padding: 10px;
    font-size: 14px;
    border: 1px solid #ccc;
    border-radius: 5px;
    width: 200px;
    color:rgb(2, 41, 2);
  }

  button {
    background-color: #4caf50;
    color: white;
    padding: 10px 15px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-weight: bold;
    transition: 0.3s ease;
  }

  button:hover {
    background-color: #388e3c;
  }

  table {
    margin: 0 auto;
    width: 90%;
    border-collapse: collapse;
    margin-top: 20px;
    background: white;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    
  }

  th, td {
    padding: 12px;
    border: 1px solid #ddd;
    text-align: center;
  }

  th {
    background-color: #e8f5e9;
    color: #2e7d32;
  }

  td{
    color:rgb(7, 43, 2);
  }

  tr:nth-child(even) {
    background-color: #f9fbe7;
  }

  input[type="number"], input[type="date"] {
    width: 120px;
  }

  .footer {
      text-align: center;
      font-size: 14px;
      padding: 20px;
      background: #e8f5e9;
      color: #555;
      margin-top: 40px;
      
</style>

</head>




<body>
    <header>
  Manage Market Prices - Farmer Helps Admin
</header>

<nav>
  <a href="adminDashboard.html"><i class="fas fa-home"></i> Dashboard</a>
  
  <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
</nav>
    
    <h1>Add New Price</h1>
    <form method="POST">
        <select name="center_id" required>
            <option value="">--Select Center--</option>
            <?php while($center = $centers->fetch_assoc()): ?>
                <option value="<?= $center['id'] ?>"><?= $center['name'] ?></option>
            <?php endwhile; ?>
        </select>
        <select name="vegetable_id" required>
            <option value="">--Select Vegetable--</option>
            <?php while($veg = $vegetables->fetch_assoc()): ?>
                <option value="<?= $veg['id'] ?>"><?= $veg['name'] ?></option>
            <?php endwhile; ?>
        </select>
        <input type="number" step="0.01" name="price" placeholder="Price" required>
        <input type="date" name="date" required>
        <button type="submit" name="add">Add Price</button>
    </form>

    <h1>Existing Prices</h1>
    <table border="1">
        <tr>
            <th>Economic Center</th>
            <th>Vegetable</th>
            <th>Price (LKR)</th>
            <th>Date</th>
            <th>Actions</th>
        </tr>
        <?php while($row = $prices->fetch_assoc()): ?>
            <tr>
                <form method="POST">
                    <td><?= $row['center'] ?></td>
                    <td><?= $row['vegetable'] ?></td>
                    <td>
                        <input type="number" step="0.01" name="price" value="<?= $row['price'] ?>" required>
                    </td>
                    <td>
                        <input type="date" name="date" value="<?= $row['date'] ?>" required>
                    </td>
                    <td>
                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                        <button type="submit" name="update">Update</button>
                        <button type="submit" name="delete" onclick="return confirm('Are you sure?')">Delete</button>
                    </td>
                </form>
            </tr>
        <?php endwhile; ?>
    </table>

    <div class="footer">
  &copy; 2025 Farmer Helps | Admin Panel
</div>

</body>
</html>
