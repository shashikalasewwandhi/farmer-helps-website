<?php
$mysqli = new mysqli("localhost", "root", "", "help_farmer");
if ($mysqli->connect_error) die("Connection failed: " . $mysqli->connect_error);

$result = $mysqli->query("SELECT * FROM crops ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Crops | Admin</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <style>
    body { font-family: Arial; background: #f3fcf5; margin: 0; padding: 0; }
    .container { max-width: 1000px; margin: 40px auto; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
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

    h2 { text-align: center; color: #2e7d32; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    th, td { border: 1px solid #ccc; padding: 12px; text-align: left; }
    th { background: #e8f5e9; color: #2e7d32; }
    .img-thumb { width: 100px; height: auto; }
    .actions a { padding: 6px 12px; color: white; text-decoration: none; border-radius: 4px; }
    .edit-btn { background: #4caf50; }
    .delete-btn { background: #f44336; }
  </style>
</head>
<body>
  <div class="container">
    <h2>🌱 Manage Crops</h2>

    <nav>
      <a href="adminDashboard.html"><i class="fas fa-home"></i> Dashboard</a>
      <a href="crop-details.html"><i class="fas fa-seedling"></i> Add Crop</a>
      <a href="manage-crop.php"><i class="fas fa-list"></i> View Crops</a>
      <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </nav>

    <table>
      <thead>
        <tr>
          <th>Image</th>
          <th>Name</th>
          <th>Created At</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
          <tr>
            <td><img src="<?= htmlspecialchars($row['image_path']) ?>" class="img-thumb" alt="Crop Image"></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['created_at']) ?></td>
            <td class="actions">
              <a class="edit-btn" href="edit-crop.php?id=<?= $row['id'] ?>">Edit</a>
              <a class="delete-btn" href="delete-crop.php?id=<?= $row['id'] ?>" onclick="return confirm('Are you sure you want to delete this crop?');">Delete</a>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</body>
</html>

<?php $mysqli->close(); ?>
