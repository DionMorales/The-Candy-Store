<?php
    $username = 'Dion';
    $pagbati = 'Hello, ' .$username;
    $offer = array ("Chocolates", 5, 10, 5);
    $reg_price = $offer[1] * $offer[2];
    $offer_price = $offer[1] * $offer[3];
    $saving = $reg_price - $offer_price;
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>CANDY STORE</title>
        <link rel="stylesheet" href="styles.css">
    </head>
    <body>
            <h1>THE CANDY STORE</h1>
            <h2>MULTI-BUY OFFER</h2>

            <p class="greeting"><?= $pagbati ?></p>

            <p class="offer-details">
                Buy <?= $offer[1] ?> packs of <?= $offer[0] ?> for $<?= $offer_price ?><br>
                <span class="usual">(usual price $<?= $reg_price ?>)</span>
            </p>
        </div>
    </body>


</html>


