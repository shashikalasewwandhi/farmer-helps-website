<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

// 🔧 Database connection setup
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

// 🛡️ Ensure logged-in user
if (!isset($_SESSION['user'])) {
    header('Location: login.html');
    exit;
}

// 🔄 Get updated farmer data from DB
$session_email = $_SESSION['user']['email'] ?? null;

if ($session_email) {
    $stmt = $pdo->prepare("SELECT * FROM farmers WHERE email = ?");
    $stmt->execute([$session_email]);
    $farmer = $stmt->fetch();

    if (!$farmer) {
        die("Farmer not found.");
    }

    $_SESSION['user'] = $farmer;
} else {
    die("User session email not set.");
}

// 📝 Handle Profile Update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $location = $_POST['location'];

    // 🖼️ Handle profile picture upload
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === 0) {
        $filename = uniqid() . '_' . basename($_FILES['profile_picture']['name']);
        $targetPath = "uploads/$filename";
        move_uploaded_file($_FILES['profile_picture']['tmp_name'], $targetPath);
        $farmer['profile_picture'] = $filename;
    }

    // ✅ Update profile in DB
    $sql = "UPDATE farmers SET name = ?, phone = ?, location = ?, profile_picture = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $name,
        $phone,
        $location,
        $farmer['profile_picture'] ?? $farmer['profile_picture'],
        $farmer['id']
    ]);

    // 🔁 Refresh session with updated data
    $stmt = $pdo->prepare("SELECT * FROM farmers WHERE id = ?");
    $stmt->execute([$farmer['id']]);
    $updated_farmer = $stmt->fetch();

    $_SESSION['user'] = $updated_farmer;
    $farmer = $updated_farmer;

    echo "<script>alert('Profile updated successfully!'); window.location.reload();</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <title>Edit Profile - Farmer Helps</title>
  <style>
    body {
  font-family: 'Poppins', sans-serif;
  background: linear-gradient(to right, #e8f5e9, #ffffff);
  margin: 0;
  padding: 0;
}

.profile-container {
  max-width: 500px;
  margin: 60px auto;
  background-color: #ffffff;
  padding: 35px 40px;
  border-radius: 15px;
  box-shadow: 0 12px 30px rgba(0, 0, 0, 0.1);
  text-align: center;
  transition: all 0.3s ease;
}

.profile-container h2 {
  margin-bottom: 25px;
  color: #2e7d32;
  font-size: 26px;
  letter-spacing: 1px;
}

.profile-image-preview {
  width: 120px;
  height: 120px;
  border-radius: 50%;
  object-fit: cover;
  border: 4px solid #66bb6a;
  margin-bottom: 15px;
  transition: transform 0.3s ease;
}

.profile-image-preview:hover {
  transform: scale(1.05);
}

form input,
form select,
form input[type="file"] {
  width: 100%;
  padding: 12px 15px;
  margin: 12px 0;
  border: 1px solid #ccc;
  border-radius: 10px;
  font-size: 15px;
  transition: border-color 0.3s ease, box-shadow 0.3s ease;
}

form input:focus,
form select:focus {
  border-color: #4caf50;
  box-shadow: 0 0 8px rgba(76, 175, 80, 0.2);
  outline: none;
}

form button {
  background: linear-gradient(to right, #66bb6a, #43a047);
  color: white;
  padding: 14px;
  width: 100%;
  border: none;
  border-radius: 10px;
  font-size: 16px;
  font-weight: bold;
  cursor: pointer;
  margin-top: 20px;
  transition: background 0.3s ease;
}

form button:hover {
  background: linear-gradient(to right, #43a047, #2e7d32);
}

a {
  text-decoration: none;
  color: #2e7d32;
  font-weight: 500;
  display: inline-block;
  margin-top: 20px;
  transition: color 0.3s ease;
}

a:hover {
  color: #1b5e20;
}

    
  </style>
</head>
<body>

  <div class="profile-container">
    <h2>Edit Your Profile</h2>

    <div style="text-align: right; margin-bottom: 10px;">
  <label style="font-size: 14px; font-weight: 500;">
    <input type="checkbox" id="langToggle" /> සිංහල / English
  </label>
</div>


    <form method="POST" enctype="multipart/form-data">
      <img src="uploads/<?= htmlspecialchars($farmer['profile_picture'] ?? 'default.png') ?>" alt="Profile Picture" class="profile-image-preview"><br>

      <input type="file" name="profile_picture"><br>
      <input type="text" name="name" value="<?= htmlspecialchars($farmer['name']) ?>" required>
      <input type="text" name="phone" value="<?= htmlspecialchars($farmer['phone']) ?>" required>
      <input type="text" name="location" value="<?= htmlspecialchars($farmer['location']) ?>" required>

      <button type="submit">Save Changes</button>
    </form>

    <p><a href="farmerDashboard.php">← Back to Dashboard</a></p>
  </div>
   
  <script>
  document.addEventListener("DOMContentLoaded", () => {
    const translations = {
      "Edit Your Profile": {
        "en": "Edit Your Profile",
        "si": "ඔබගේ පැතිකඩ සකසන්න"
      },
      "Save Changes": {
        "en": "Save Changes",
        "si": "වෙනස්කම් සුරකින්න"
      },
      "← Back to Dashboard": {
        "en": "← Back to Dashboard",
        "si": "← පාලක පුවරුවට ආපසු යන්න"
      }
    };

    const langToggle = document.getElementById("langToggle");

    const elementsToTranslate = {
      heading: document.querySelector("h2"),
      button: document.querySelector("form button"),
      link: document.querySelector("a")
    };

    function translate(lang) {
      if (elementsToTranslate.heading)
        elementsToTranslate.heading.innerText = translations["Edit Your Profile"][lang];

      if (elementsToTranslate.button)
        elementsToTranslate.button.innerText = translations["Save Changes"][lang];

      if (elementsToTranslate.link)
        elementsToTranslate.link.innerText = translations["← Back to Dashboard"][lang];
    }

    // Initial language
    let currentLang = "en";

    // Toggle Event
    langToggle.addEventListener("change", () => {
      currentLang = langToggle.checked ? "si" : "en";
      translate(currentLang);
    });
  });
</script>


</body>
</html>
