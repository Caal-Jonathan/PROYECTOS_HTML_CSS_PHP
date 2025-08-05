<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NOMBRE</title>
    <link rel="stylesheet" href="style.css" type="text/css">
</head>
<body>
    <h1>SALUDO</h1>
    <form method="post" class="form">
<label>INGRESE SU NOMBRE</label><br>
<input type="text" name="nombre" id=""><br>
<input type="submit" value="CONFIRMAR" class="boton">

    </form>

    <?php
    if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["nombre"])){

$nombre = $_POST["nombre"];

echo '<p class="saludo">¡HOLA ' .$nombre. '!</p>';

    }
    
    ?>

    <footer>&copy; DERECHOS RESERVADOS</footer>
</body>
</html>