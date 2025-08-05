<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>DIVISION DE DOS NUMEROS</title>
    <link rel="stylesheet" href="style.css" />
  </head>
  <body>
    <h1>DIVISIÓN</h1>
    <form action="index.php" method="post" class="form">
      <label>INGRESE LOS DOS NUMEROS A DIVIDIR</label><br>
      <label class="num1">NUMERADOR</label>
      <input type="number" name="num_1" />
      <label class="num2"">DENOMINADOR</label>
      <input type="number" name="num_2" /><br>
      <input type="submit" value="DIVISION" class="boton"/><br>
    </form>
    <?php
  if( $_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["num_1"], $_POST["num_2"]) &&
is_numeric($_POST["num_1"]) && is_numeric($_POST["num_2"])){

$num1 = $_POST["num_1"];
$num2 = $_POST["num_2"];

if($num2 == 0){
    echo'<p class="error">MATH ERROR</p>';
}else{
    $division = $num1 / $num2;
    echo '<p class="division">RESULTADO DE LA DIVISION:'.$division.'</p>';
}
}
?>

<footer>&copy; DERECHOS RESERVADOS</footer>
</body>

</html>

