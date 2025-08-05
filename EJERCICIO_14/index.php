<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OPERACION ARITMETICA</title>
    <link rel="stylesheet" href="style.css" type="text/css">
</head>
<body>
    <h1>ARITMETICA</h1>
    <form method="post" class="form">

        <label>OPERACIÓN</label><br>
        <h2>(3 + 2)(2^2) <br> 
    PRESIONAR PARA MOSTRAR SOLUCIÓN <br></h2>
        <input type="submit" value="SOLUCION" class="boton">
    </form>

<?php
if($_SERVER["REQUEST_METHOD"] === "POST"){
$solucion = "20";

echo '<p class="soluc"> RESULTADO DE LA OPERACION ES: ' .$solucion. '</p>';

}

?>
    <footer>&copy; DERECHOS RESERVADOS</footer>
</body>
</html>






