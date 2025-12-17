<?php include 'utilities.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Calculadora de Datos Estadísticos</title>
<link rel="stylesheet" href="estilos.css">
</head>
<body class="estadisticos-fondo">
<div class="contenedor">
<h2>Calculadora Estadística</h2>
<form method="post">
    <label>Cantidad de notas:</label>
    <input type="number" name="cantidad" required>
    <input type="submit" name="generar" value="Generar Campos" class="boton">
</form>

<?php
if (isset($_POST['generar'])){
    $cantidad = $_POST['cantidad'];
    $error = Validator::validarCampo($cantidad, "Cantidad de notas");
    if ($error) { echo "<p class='error'>$error</p>"; return; }
    echo "<form method='post'>";
    for($i=0;$i<$cantidad;$i++) echo "Nota ".($i+1).": <input type='number' step='0.01' name='notas[]' required><br>";
    echo "<input type='submit' name='calcular' value='Calcular' class='boton'></form>";
}

if (isset($_POST['calcular'])){
    $notas = $_POST['notas'];
    $errores = Validator::validarArregloNumerico($notas);
    if (!empty($errores)) { foreach ($errores as $e) echo "<p class='error'>$e</p>"; return; }
    $res = MathHelper::calcularEstadisticas($notas);
    echo "<div class='resultado'>
                <h3>Resultados:</h3>
                Promedio: {$res['media']}<br>Desviación estándar: {$res['desv']}<br>Mínima: {$res['min']}<br>Máxima: {$res['max']}<br>
            </div>";
}
?>

</div>
<a href="index.php" class="boton">Volver al Menú</a>
<?php include 'footer.php'; ?>
</body></html>
