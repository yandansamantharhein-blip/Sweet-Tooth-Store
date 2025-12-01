<?php
$username = "Sam";
$greeting = "Hello Welcome to Sweet tooth" , "$username";
if($name) {
    $sgreeting = "Hello" .$name;
$sproduct = "Lollipop";
$scost = 10;
$stotal = [];
for ($i = 1; $i <= 15; $i ++){
    $ssubtotal = $scost * $i;
    $sdiscount = ($ssubtotal * ($i*4)) / 100;
    $sprice = $ssubtotal - $sdiscount;
    $stotal[$i]= $sprice;
}
}

?>
<!DOCTYPE html>
<html>
  <head>
    <title>The Sweet tooth</title>
    <link rel="stylesheet" href="css/styles.css">
  </head>
  <body> {
    font-family: Arial;
    }
    
    <h1>The Sweeth tooth Store</h1>
    <nav>
      <a href="index.php">Home</a> | 
      <a href="candy.php">Candy</a> | 
      <a href="about.php">About</a> | 
      <a href="contact.php">Contact</a>
    </nav>

    <footer>&copy; <?php echo date('Y')?></footer>
  </body>
</html>