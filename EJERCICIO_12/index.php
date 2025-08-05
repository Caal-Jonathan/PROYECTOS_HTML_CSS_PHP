<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ALMACENAR VARIABLE</title>
    <link rel="stylesheet" href="style.css" type="text/css">
</head>
<body>
     <h1>PRESIONAR EL BOTÓN</h1><br>

    <form method="post">
      <input type="submit" value="IMPRIMIR" class="boton"><br>
    </form>
    <?php
    if($_SERVER["REQUEST_METHOD"] === "POST"){

        $hola = "¡HOLA MUNDO!";
        echo '<p class="hola"> ' .$hola. '</p>';
    }
    ?>

    <footer>&copy; DERECHOS RESERVADOS</footer>
</body>
</html>