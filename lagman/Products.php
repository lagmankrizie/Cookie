<!DOCTYPE html>
<html>
  <head>
    <title>Cookies Shop</title>
    <link rel="stylesheet" href="css/styles.css">
  </head>
  <body>
    <?= require 'includes/header.php' ?>
<?php $username = 'Krizie'?>
<p>Welcome, <?php echo $username?></p>
<h2>Cookie Discount</h2>
<table>
    <tr>
        <th>PACKS</th>
        <th>PRICE</th>
    </tr>
    <tr?>
        <td>1 pack</td>
        <td>$35</td>
    </tr>
    <tr?>
        <td>2 pack</td>
        <td>$70</td>
    </tr>
    <tr?>
        <td>3 pack</td>
        <td>$105</td>
    </tr>
    <tr?>
        <td>4 pack</td>
        <td>$130</td>
    </tr>
</table>
<?= include 'includes/footer.php' ?>
</body>
</html>