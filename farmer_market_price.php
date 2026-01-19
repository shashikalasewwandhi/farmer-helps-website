<?php
session_start();

// Database connection
$conn = new mysqli('localhost', 'root', '', 'help_farmer');
$conn->set_charset("utf8mb4"); // Supports Sinhala and Unicode

//Language handling (GET > POST > SESSION > fallback)
$lang = $_GET['lang'] ?? $_POST['lang'] ?? $_SESSION['lang'] ?? 'en';
$_SESSION['lang'] = $lang;

// ranslation Loader (uses correct DB columns: `key`, `lang`, `value`)
$translations = [];
$stmt = $conn->prepare("SELECT `key`, `value` FROM translations WHERE lang = ?");
$stmt->bind_param("s", $lang);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $translations[$row['key']] = $row['value'];
}

// Translation function
function t($key) {
    global $translations;
    return $translations[$key] ?? $key;
}

// Load economic centers
$centers = $conn->query("SELECT * FROM economic_centers");

// Handle market price retrieval
$prices = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['center_id'])) {
    $center_id = $_POST['center_id'];
    $stmt = $conn->prepare("SELECT v.name, mp.price, mp.date 
                            FROM market_prices mp 
                            JOIN vegetables v ON mp.vegetable_id = v.id 
                            WHERE mp.center_id = ?");
    $stmt->bind_param("i", $center_id);
    $stmt->execute();
    $prices = $stmt->get_result();
}
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>">
<head>
    <meta charset="UTF-8">
    <title>Farmer Market Prices</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f1f8e9;
            margin: 0;
            padding: 20px;
            color: #2e7d32;
        }
        header {
            background-color: rgba(119, 250, 147, 0.2);
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }
        .logo-box {
            display: flex;
            align-items: center;
            font-size: 24px;
            font-weight: 600;
        }
        .logo-box img {
            height: 47px;
            margin-right: 17px;
        }
        .go-home {
            text-decoration: none;
            background: #1f8812;
            color: #fff;
            padding: 10px 18px;
            border-radius: 6px;
            font-weight: bold;
        }
        .go-home:hover {
            background: #e8f5e9;
            color: #1f8812;
        }
        .container {
            max-width: 1150px;
            margin: 30px auto;
            padding: 20px;
        }
        h1, h2 {
            text-align: center;
            color: #2e7d32;
        }
        form {
            text-align: center;
            margin-bottom: 30px;
        }
        select, button {
            padding: 10px;
            font-size: 16px;
            margin: 0 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        button {
            background-color: #4caf50;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background-color: #388e3c;
        }
        table {
            margin: 0 auto;
            border-collapse: collapse;
            width: 80%;
            background: white;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 12px 20px;
            border-bottom: 1px solid #ddd;
            text-align: left;
            font-weight: bold;
        }
        th {
            background-color: #c8e6c9;
            color: #2e7d32;
        }
        tr:nth-child(even) {
            background-color: #f9fbe7;
        }
        tr:hover {
            background-color: #e8f5e9;
        }
        .lang-switch {
  position: absolute;
  top: 50px;
  right: 650px;
  font-size: 14px;
}
.lang-switch a {
  margin: 0 5px;
  font-weight: bold;
  text-decoration: none;
}
        
    </style>
</head>
<body>

<header>
  <div class="logo-box">
    <img src="logo.png" alt="Logo">
    Farmer Helps
  </div>
  <div class="lang-switch">
    <?= t('🌐 Select language') ?>:
    <a href="?lang=en">English</a> |
    <a href="?lang=si">සිංහල</a>
  </div>
  <a class="go-home" href="farmerDashboard.php"><?= t('go_back') ?></a>
</header>

<div class="container">
    <h1><?= t('select_center') ?></h1>
    <form method="POST" action="?lang=<?= $lang ?>">
        <select name="center_id" required>
            <option value=""><?= t('select_center') ?></option>
            <?php while($center = $centers->fetch_assoc()): ?>
                <option value="<?= $center['id'] ?>"><?= $center['name'] ?></option>
            <?php endwhile; ?>
        </select>
        <input type="hidden" name="lang" value="<?= $lang ?>">
        <button type="submit"><?= t('view_prices') ?></button>
    </form>

    <?php if (!empty($prices)): ?>
        <h2><?= t('market_prices') ?></h2>
        <table>
            <tr>
                <th><?= t('vegetable') ?></th>
                <th><?= t('price/1kg') ?></th>
                <th><?= t('date') ?></th>
            </tr>
            <?php while($row = $prices->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['name'] ?></td>
                    <td><?= $row['price'] ?></td>
                    <td><?= $row['date'] ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php endif; ?>
</div>

</body>
</html>
<?php $conn->close(); ?>
