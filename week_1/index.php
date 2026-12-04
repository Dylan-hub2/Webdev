<!DOCTYPE html>
<html lang="nl">

<?php
include "./includes/db.php";
$products = $pdo->query("SELECT * FROM products")->fetchAll();
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZiektenSpot</title>
    <link rel="stylesheet" href="style.css">
</head>


<body>
    <!-- titel -->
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
    <!-- producten -->
    <div class="image">
        <?php foreach ($products as $product) { ?>
            <a href="detail.php?id=<?php echo $product['id']; ?>">
                <img src="Images/<?php echo htmlspecialchars($product['image']); ?>.jpeg"
                alt="<?php echo htmlspecialchars($product['name']); ?>">
                <span class="naam"><?php echo htmlspecialchars($product['name']); ?></span>
                <span class="prijs">&euro; <?php echo htmlspecialchars($product['price']); ?></span>
            </a>
        <?php } ?>
    </div>

<!-- informatie -->
        <div class="informatie">
            <h3>Over onze ziekten</h3>
            <ol>
                <li><a href="https://nl.wikipedia.org/wiki/Tuberculose" target="_blank">Lees meer over Tuberculose</a>
                </li>
                <li><a href="https://nl.wikipedia.org/wiki/Kanker" target="_blank">Lees meer over Kanker</a></li>
                <li><a href="https://nl.wikipedia.org/wiki/Cholera" target="_blank">Lees meer over Cholera</a></li>
                <li><a href="https://nl.wikipedia.org/wiki/Tetanus" target="_blank">Lees meer over Tetanus</a></li>
                <li><a href="https://nl.wikipedia.org/wiki/Diabetes" target="_blank">Lees meer over Diabetes</a></li>
                <li><a href="https://nl.wikipedia.org/wiki/COVID-19" target="_blank">Lees meer over Covid-19</a></li>
            </ol>
        </div>

    </div>

</body>

</html>