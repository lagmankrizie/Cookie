<?php 
$username = 'Krizie';
$greeting = 'Hello';
$offer = [
    [$item = 'Chocolate Chip'],
    [$price = 35],
    [$quantity = 3],
    [$discounted = 1]
];

$usual_price = $quantity * $price;
$offer_price = $price * $quantity * $discounted;
$saving = $usual_price - $offer_price;

?>

<!DOCTYPE html>
<html>
    <head>
        <title>Cookies Shop</title>
        <link rel= "stylesheet" href = "css/styles.css">
    </head>

    <body>
        <h1>The Cookies Shop</h1>
        <h2>Offers</h2>
        <p>Hello, <?php echo $username ?></p>
        <p>Buy <?php echo $quantity ?> packs of <?php echo $item;?> for $<?php echo $price ?></p>
        <p>(usual price $<?php echo $saving ?>)</p>
        <div class = "offer">save $<?php echo $saving ?></div>
    </body>
</html>
