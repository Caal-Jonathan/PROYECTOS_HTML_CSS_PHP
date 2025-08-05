<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>NUMEROS IMPARES</title>
    <link rel="stylesheet" type="text/css" href="style.css" />
  </head>
  <body>
    <h1>BUSCADOR DE NUMEROS IMPARES</h1>
    <form class="form" method="post">
        <label>INGRESE UN NUMERO</label><br>
      <input type="number" name="num_1" /><br>
      <input type="submit" value="CALCULAR" class="boton"/>
    </form>
    <?php
    if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["num_1"]) && is_numeric($_POST["num_1"])){
$num1 = $_POST["num_1"];
echo '<p class="mensaje">NUMEROS IMPARES ENCONTRADOS </p>';
echo '<div style="text-align:center;">';
for($i = 1;$i <= $num1; $i++){
    if($i % 2 == 1){
        echo '<span class="impar"> '. $i .',</span>';
    }
}
    }
?>
<footer>&copy; DERECHOS RESERVADOS</footer>
  </body>
</html>
