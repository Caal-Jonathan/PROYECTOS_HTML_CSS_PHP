<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>VERIFICAR CONTRASEÑA</title>
    <link rel="stylesheet" type="text/css"href="style.css" />
  </head>
  <body>
    <h1>INGRESE LA CONTRASEÑA</h1>
    <form  class="form"method="post">
      <label>CONTRASEÑA</label><br>
      <input type="password" name="contra" id="" /><br>
      <input type="submit" value="VERIFICAR" class="boton"/><br>
    </form>

<?php
if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["contra"])){
$contra_sistema = "cursophp";
$contra_ingresada = $_POST["contra"];

if (strtolower($contra_sistema) === strtolower($contra_ingresada)) {
    echo '<p class = "correcta">CONTRASEÑA CORRECTA</p>';
} else {
    echo '<p class = "incorrecta">ERROR: CONTRASEÑA INCORRECTA</p>';
}
}
//NOTA:
//(STRTOLOWER), convierte todos los caracteres o la cadena en si, ha letras minusculas,
//para facilitar el leer la contraseña.
?>
<footer>&copy; DERECHOS RESERVADOS</footer>
  </body>
</html>



