<?php
    $price = 50;
    $qty = 3;
    $discount = 20;

    $subtotal = $price * $qty;
    $total = $subtotal - $discount;
    $freeShip = ($total >= 100) ? "Yes (Free Delivery)" : "No (30 Fee)";
?>

<!DOCTYPE html>
<html>
    <head>
            <?php require 'includes/header.php'; ?>
            <link rel="stylesheet" href="styles.css">
    </head>
    <body>
        <h3>Welcome Back, Dion</h3>
        <h2>PROTEIN CANDY BAR DISCOUNT</h2>
    </body>

    <table>
        <tr>
            <th>PACK</th>
            <th>PRICE</th>
        </tr>
        <tr>
            <td>1 pack</td>
            <td>$1.92</td>
        </tr>

        <tr>
            <td>2 pack</td>
            <td>$3.68</td>
        </tr>

        <tr>
            <td>3 pack</td>
            <td>$5.28</td>
        </tr>

        <tr>
            <td>4 pack</td>
            <td>$5.72</td>
        </tr>

        <tr>
            <td>5 pack</td>
            <td>$8</td>
        </tr>

        <tr>
            <td>6 pack</td>
            <td>$9.12</td>
        </tr>

        <tr>
            <td>7 pack</td>
            <td>$10.08</td>
        </tr>

        <tr>
            <td>8 pack</td>
            <td>$10.88</td>
        </tr>

        <tr>
            <td>9 pack</td>
            <td>$11.52</td>
        </tr>

        <tr>
            <td>10 pack</td>
            <td>$12</td>
        </tr>
    </table>
</html>

<?php require 'includes/footer.php'; ?>