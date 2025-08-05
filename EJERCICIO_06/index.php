<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>IMPRESION DE NOMBRE</title>
    <link rel="stylesheet" type="text/css" href="style.css" />
  </head>
  <body>
    <h1>IMPRESIÓN</h1>
    <form class="form" method="post">
        <label>INGRESE LA PALABRA A IMPRIMIR</label><br>
      <input type="text" name="palabra" /><br>
      <input type="submit" value="INGRESAR" class="boton" />
    </form>
    <?php
    if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["palabra"])){

$palabra = $_POST["palabra"];

for($i = 1; $i <= 10; $i++){
    echo '<p class="palabra">-'.$palabra.'</p>';
}
    }
?>

<footer>&copy; DERECHOS RESERVADOS</footer>
  </body>
</html>

