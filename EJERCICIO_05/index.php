<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>IMPUESTOS</title>
    <link rel="stylesheet" type="text/css" href="style.css" />
  </head>
  <body>
    <h1>IMPUESTOS</h1>
    <form method="post" class="form">
        <label>EDAD</label>
      <input class="edad" type="number" name="edad" /><br>
      <label>INGRESOS</label>
      <input class="ingreso"type="number" name="ingresos" step="0.01" /><br>
      <input type="submit" value="CALCULAR" class="boton" />
    </form>

<?php
    if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["edad"],$_POST["ingresos"]) &&
    is_numeric($_POST["edad"]) && is_numeric($_POST["ingresos"])){

$edad = $_POST["edad"];
$ingreso = $_POST["ingresos"];

if($edad > 16 && $ingreso >= 1000){
    echo'<p class="pagar">DEBE PAGAR IMPUESTOS</p>';
}else{
    echo'<p class="no_pagar">NO ESTA EN LA OBLIGACION DE PAGAR IMPUESTOS</p>';
}
    }
?>

<footer>&copy; DERECHOS RESERVADOS</footer>
  </body>
</html>

