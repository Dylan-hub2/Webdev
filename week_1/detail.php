<!DOCTYPE html>
<html lang="en">
<?php
include "./includes/db.php";
$id = $_GET['id'];
$products = $pdo->query("SELECT * FROM products where id = $id")->fetch();
echo "Er staan " . count($products) . " producten in de database.";
?>


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kanker</title>
    <link rel="stylesheet" href="style.css">
</head>
<header>
    <a href="index.php">
        <img src="Images/logo.png" width="75" height="75" alt="Logo">
    </a>
    <h1> Kanker: €20</h1>
</header>
<body>
<div class="tekst">
    
    <img src="Images/Kanker.jpeg" width="300" height="200" alt="Kanker">
    
    <h2> Symptomen </h2>
    
    <ul>
        <li>Spierstijfheid</li>
        <li>Spasmen</li>
        <li>Moeite met slikken</li>
        <li>Koorts</li>
        <li>Zweten</li>
        <li>Verhoogde hartslag</li>
    </ul>
    
    <ul>
        <div class="informatie">
         <ul>
        <li><a href="index.php">Terug naar de hoofdpagina</a></li>
        <li><a href="bestellenkanker.php">Bestellen</a></li>
    </ul>
</div>
</body>
</html>