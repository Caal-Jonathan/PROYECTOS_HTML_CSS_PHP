<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>INVERSIONES</title>
    <link rel="stylesheet" type="text/css" href="style.css" />
  </head>
  <body>
    <h1>CALCULO DE INVERSIÓN</h1>
    <form class="form" method="post">
      <label>CAPITAL</label>
      <input type="number" name="dinero" /><br>
      <label>INTERESES</label>
      <input type="number" step="0.01" name="porcentaje" /><br>
      <label>AÑOS</label>
      <input type="number" name="años" /><br>
      <input type="submit" value="CALCULAR" class="boton"/>
    </form>
    <?php
    if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["dinero"]) && isset($_POST["porcentaje"])
        && isset($_POST["años"]) && is_numeric($_POST["dinero"]) && is_numeric($_POST["años"]) 
    && is_numeric($_POST["porcentaje"])){
$inversion = $_POST["dinero"];
$porcentaje = $_POST["porcentaje"];
$años = $_POST["años"];

for($i = 1; $i <= $años;$i++){
    $inversion = $inversion*(1 + $porcentaje)**$i;
    echo '<p class="inversion">AÑO '.$i. ' : Q' . number_format($inversion, 2) . '</p>';
}
}
?>

<footer>&copy; DERECHOS RESERVADOS</footer>

  </body>
</html>
