<?php
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Ensure form was submitted via POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $cropName = trim($_POST['crop_name']);
  $imageFile = $_FILES['crop_image'];

  // Validate fields
  if (empty($cropName) || $imageFile['error'] !== 0) {
    die("Crop name and image are required.");
  }

  // Create uploads directory if not exists
  $uploadDir = "uploads/";
  if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
  }

  // Create unique image name
  $imageName = uniqid("crop_") . basename($imageFile["name"]);
  $targetPath = $uploadDir . $imageName;

  // Move uploaded file
  if (move_uploaded_file($imageFile["tmp_name"], $targetPath)) {
    // Save data to DB
    $stmt = $conn->prepare("INSERT INTO crops (name, image_path) VALUES (?, ?)");
    $stmt->bind_param("ss", $cropName, $targetPath);

    if ($stmt->execute()) {
      header("Location: crop-details.html?success=1");
      exit();
    } else {
      echo "Database error: " . $stmt->error;
    }
    $stmt->close();
  } else {
    echo "Image upload failed.";
  }
} else {
  echo "Invalid request.";
}

$conn->close();
?>
