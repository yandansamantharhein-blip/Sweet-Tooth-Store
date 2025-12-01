<?php
$username = "Sam";
$greeting = "Hello Welcome to Sweet tooth", "$username" ;
$offer = [
    "Lollipop" ,
    'strawberry' => 5,
    'lychee' => 5,
    'blueberry' => 4,
];
$usual_price = $offer[1] * $offer[2];
$offer_price = $offer[1] * $offer[3];
$saving = $susual_price - $soffer_price;

?>

<!DOCTYPE html>
<html>
  <head>
    <title>The Sweet tooth Store</title>
    <link rel="stylesheet" href="css/styles.css">
  </head>
  <body> 
    <h2>Multi-Buy offer</h2>
    <p>fat: <?php echo $offer['strawberry6']; ?>$</p>
    <p>sugar: <?php echo $offer['lychee'];?> </p>
    <p>salt: <?php echo $offer ['blueberry']; ?> </p>

    <footer>&copy; <?php echo date('Y')?></footer>
  </body>
</html>

