<?php
session_start();

// Get current language
$lang = $_GET['lang'] ?? $_SESSION['lang'] ?? 'en';
$_SESSION['lang'] = $lang;

// Connect DB
$conn = new mysqli("localhost", "root", "", "help_farmer");
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Load translations from DB
$trans = [];
$stmt = $conn->prepare("SELECT `key`, `value` FROM translations WHERE lang = ?");
$stmt->bind_param("s", $lang);
$stmt->execute();
$result_trans = $stmt->get_result();
while ($row = $result_trans->fetch_assoc()) {
  $trans[$row['key']] = $row['value'];
}

// Load crops
$result = $conn->query("SELECT * FROM crops ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($lang) ?>">
<head>
  <meta charset="UTF-8" />
  <title><?= $trans['page_title'] ?? 'Crop Guide' ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="crop-guide.css" />
</head>
<style>
  .lang-switch {
    position: relative;
    top: 5px;
    text-align: center;
    font-size: 14px;
  }

  .lang-switch a {
    margin: 0 5px;
    font-weight: bold;
    text-decoration: none;
  }
</style>
<body>

<header>
  <div class="logo-box">
    <img src="logo.png" alt="Logo">
    Farmer Helps
  </div>
  <div class="lang-switch">
    <?= $trans['language_select'] ?? '🌐Select Language:' ?>
    <a href="?lang=en">English</a> |
    <a href="?lang=si">සිංහල</a>
  </div>
  <a class="go-home" href="farmerDashboard.php"><?= $trans['go_back'] ?? '← Go Back' ?></a>
</header>

<div class="container">
  <h1><?= $trans['header_title'] ?? 'Crop Guide' ?></h1>

  <div class="search-box">
    <input type="text" id="searchInput" onkeyup="filterCards()" placeholder="<?= $trans['search_placeholder'] ?? 'Search...' ?>">
  </div>

  <div id="noResultMessage"><?= $trans['no_result'] ?? 'No crops found.' ?></div>

  <div class="card-grid" id="cropGrid">
    <?php while ($row = $result->fetch_assoc()): ?>
    <div class="card">
      <img src="<?= htmlspecialchars($row['image_path']) ?>" alt="<?= htmlspecialchars($row['name']) ?>">
      <h3><?= htmlspecialchars($row['name']) ?></h3>
      <a href="<?= htmlspecialchars($row['page_url']) ?>" class="view-btn" target="_blank"><?= $trans['view_more'] ?? 'View' ?></a>
    </div>
    <?php endwhile; ?>
  </div>
</div>

<footer>
  <?= $trans['copyright'] ?? '' ?>
</footer>

<script src="crop-guide.js"></script>
</body>
</html>
<?php $conn->close(); ?>

