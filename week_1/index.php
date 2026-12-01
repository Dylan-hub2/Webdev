<!DOCTYPE html>
<html lang="nl">

<?php
include "./includes/db.php";
$products = $pdo->query("SELECT * FROM products")->fetchAll();
echo "Er staan " . count($products) . " producten in de database.";?>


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
            <img src="Images/Logo.png" alt="Logo" width="75" height="75">
        </a>
        <h1>ZiektenSpot</h1>
    </header>


     <div id="content">
        <!-- producten -->
    <?php foreach ($products as $product) { ?>
        <div class="image">
            <a href="kanker.php">
                <img src="Images/Kanker.jpeg" alt="Kanker" width="300" height="200">
                <span class="naam">Kanker</span>
                <span class="prijs">€20</span>
            </a>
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