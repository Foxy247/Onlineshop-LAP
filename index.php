<?php

use Controller\ProductController;

require_once __DIR__ . '/vendor/autoload.php';

$shopname = "Foxy's Brilliant Emporium";
$greeting = "Welcome to my Brilliant Emporium";
$products = ProductController::userIndex();
$isShopOpen = true;




?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Shop</title>
</head>

<body>

    <?php if ($isShopOpen): ?>
        <h1><?= $shopname ?></h1>
        <p><?= $greeting ?></p>
        <br>
        <?php foreach ($products as $product): ?>
            <h2><?= htmlspecialchars($product->name) ?></h2>
            <p><?= htmlspecialchars($product->description) ?></p>
            <p><?= $product->priceInCents ?> Cent</p>
        <?php endforeach ?>
    <?php else: ?>
        <h1>The shop is undergoing maintenance.</h1>
    <?php endif; ?>

</body>

</html>