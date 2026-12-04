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
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>bestellen</title>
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

<div class="informatie">
    <h2><?php echo htmlspecialchars($product['name']); ?></h2>
    <img src="Images/<?php echo htmlspecialchars($product['image']); ?>.jpeg"
         width="300" height="200"
         alt="<?php echo htmlspecialchars($product['name']); ?>">
    <h2>Bestelling</h2>
    <p>Prijs: &euro;<?php echo htmlspecialchars($product['price']); ?></p>

    <form action="bedankt.php" method="post" class="formulier">
        <input type="hidden" name="id" value="<?php echo (int) $product['id']; ?>">

        <label for="name">Naam:</label>
        <input type="text" id="name" name="name" required>

        <label for="email">E-mail:</label>
        <input type="email" id="email" name="email" required>

        <label for="address">Adres:</label>
        <input type="text" id="address" name="address" required>

        <button type="submit">Bestellen</button>
    </form>

    <a href="index.php">Terug naar de hoofdpagina</a>
</div>
</body>
</html>