<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>CUENTA REGRESIVA</title>
    <link rel="stylesheet" type="text/css" href="style.css" />
  </head>
  <body>
    <h1>CUENTA REGRESIVA</h1>
    <form class="form" method="post">
        <label>NUMERO PARA LA CUENTA REGRESIVA</label><br>
      <input type="number" name="num_1" /><br>
      <input type="submit" value="EMPEZAR" class="boton"/>
    </form>
    <?php
    if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["num_1"]) && is_numeric($_POST["num_1"])){
$num1 = $_POST["num_1"];
echo '<p class="mensaje">CUENTA REGRESIVA</p>';
echo '<div style="text-align:center;">';
for($i = $num1;$i >= 0;$i--){
echo '<span class="cuenta"> ' .$i. ',</span'; 

}
    }
?>
<br>
<footer>&copy; DERECHOS RESERVADOS</footer>
  </body>
</html>
