<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>AÑOS VIVIDOS</title>
    <link rel="stylesheet" type="text/css" href="style.css" />
  </head>
  <body>
    <h1>AÑOS VIVIDOS</h1>
    <form class="form" method="post">
        <label>INGRESE SU EDAD</label><br>
      <input type="number" name="años" /><br>
      <input type="submit" value="CALCULAR" class="boton" />
    </form>
    <?php
   
   if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["años"]) && is_numeric($_POST["años"])){
$años = $_POST["años"];

for($i = 1; $i <= $años; $i++){
    echo '<p class="años">AÑO: '.$i.'</p>';
}
    }
?>

<footer>&copy; DERECHOS RESERVADOS</footer>
  </body>
</html>
