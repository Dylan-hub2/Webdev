<?php
include "./includes/db.php";

$id = $_POST['id'] ?? $_GET['id'] ?? null;

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    http_response_code(404);
    echo "Product niet gevonden.";
    exit;
}

$klant = $_POST['name'] ?? '';
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bedankt - ZiektenSpot</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <a href="index.php">
            <img src="Images/logo.png" alt="Logo" width="75" height="75">
        </a>
        <h1>ZiektenSpot</h1>
        <nav>
            <div class="nav-item"><a href="about.php">Over ons</a></div>
        </nav>
    </header>

    <div id="content">
        <div class="informatie">
            <h2>Bedankt<?php echo $klant ? ', ' . htmlspecialchars($klant) : ''; ?>, voor uw bestelling van <?php echo htmlspecialchars($product['name']); ?></h2>
            <img src="Images/<?php echo htmlspecialchars($product['image']); ?>.jpeg"
                 width="300" height="200"
                 alt="<?php echo htmlspecialchars($product['name']); ?>">
            <p>Uw bestelling is ontvangen en wordt verwerkt.</p>
            <a href="index.php">Terug naar de hoofdpagina</a>
        </div>
    </div>
</body>
</html>