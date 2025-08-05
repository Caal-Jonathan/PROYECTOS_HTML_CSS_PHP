<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>PAR E IMPAR</title>
    <link rel="stylesheet" type="text/css" href="style.css" />
  </head>
  <body>
    <h1>PAR E IMPAR</h1>
    <form method="post" class="form">
        <label>INGRESE UN NUMERO</label><br>
      <input type="number" name="num_1" /><br>
      <input type="submit" value="VERIFICAR" class="boton" />
    </form>
    <?php
  if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["num_1"]) && is_numeric($_POST["num_1"])){

     $num1 = $_POST["num_1"];

if($num1 % 2 == 0){
    echo '<p class = "par">NUMERO INGRESADO ES PAR</p>';
}else{
    echo'<p class= "impar">NUMERO INGRESADO ES IMPAR</p>';
}
  }
?>
<footer>&copy; DERECHOS RESERVADOS</footer>
  </body>
  
</html>
