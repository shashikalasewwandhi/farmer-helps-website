<?php
$conn = new mysqli("localhost", "root", "", "help_farmer");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$id = $_GET['id'] ?? null;
if (!$id) die("Invalid crop ID");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = $_POST['name'];

  $stmt = $conn->prepare("UPDATE crops SET name=? WHERE id=?");
  $stmt->bind_param("si", $name, $id);
  $stmt->execute();
  $stmt->close();

  header("Location: manage-crops.php");
  exit;
}

$stmt = $conn->prepare("SELECT * FROM crops WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$crop = $stmt->get_result()->fetch_assoc();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Crop</title>
  <style>
    body { font-family: Arial; background: #f3fcf5; }
    .container { max-width: 500px; margin: 50px auto; background: white; padding: 30px; border-radius: 10px; }
    h2 { text-align: center; color: #2e7d32; }
    input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 4px; }
    button { padding: 12px; background: #4caf50; color: white; border: none; border-radius: 4px; cursor: pointer; }
  </style>
</head>
<body>
  <div class="container">
    <h2>Edit Crop</h2>
    <form method="POST">
      <label>Crop Name:</label>
      <input type="text" name="name" value="<?= htmlspecialchars($crop['name']) ?>" required>
      <button type="submit">Update Crop</button>
    </form>
  </div>
</body>
</html>

<?php $conn->close(); ?>
