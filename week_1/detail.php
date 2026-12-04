<?php
include "./includes/db.php";

$id = $_GET['id'] ?? null;

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    http_response_code(404);
    echo "Product niet gevonden.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['name']); ?> - ZiektenSpot</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <header>
        <a href="index.php">
            <img src="Images/logo.png" width="75" height="75" alt="Logo">
        </a>
        <h1><?php echo htmlspecialchars($product['name']); ?>: &euro;<?php echo htmlspecialchars($product['price']); ?></h1>
        <nav>
            <div class="nav-item"><a href="about.php">Over ons</a></div>
        </nav>
    </header>

    <div id="content">
        <div class="informatie">
    <img src="Images/<?php echo htmlspecialchars($product['image']); ?>.jpeg"
         width="300" height="200"
         alt="<?php echo htmlspecialchars($product['name']); ?>">

    <h3>Over <?php echo htmlspecialchars($product['name']); ?></h3>
    <p><?php echo htmlspecialchars($product['description']); ?></p>

    <ul>
        <li><a href="index.php">Terug naar de hoofdpagina</a></li>
        <li><a href="bestellen.php?id=<?php echo (int) $product['id']; ?>">Bestellen</a></li>
    </ul>
</div>

        </div>
    </div>
</body>

</html>