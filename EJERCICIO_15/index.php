<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CALCULO DE SUELDO</title>
    <link rel="stylesheet" href="style.css" type="text/css">
</head>
<body>
<h1>CALCULO DE PAGA TOTAL</h1>
    <form method="post" class="form">
      <label>HORAS TRABAJADAS</label>
    <input type="number" name="horas" id=""/><br>
      <label>VALOR DE LA HORA TRABAJADA</label>
    <input type="number" name="valor" id="" /><br>
    <input type="submit" value="CALCULAR" class="boton"/><br>
    </form>
<?php    
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["horas"], $_POST["valor"]) 
    && is_numeric($_POST["horas"]) && is_numeric($_POST["valor"])) {
    $horas = $_POST["horas"];
    $valor = $_POST["valor"];

    $paga = $horas * $valor;

    echo '<p class="paga">HORAS TRABAJADAS: ' . $horas . ' / PAGA TOTAL POR LAS HORAS TRABAJADAS Q' . $paga . ' </p>';
}
?>
    <footer>&copy; DERECHOS RESERVADOS</footer>
</body>
</html>