<?php include 'utilities.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Problema 1</title>
<link rel="stylesheet" href="estilos.css">   
</head>
<body class="positivos-fondo">

<h2>Problema 1: Estadísticas de 5 números</h2>
<form method="post">
    <label>Ingrese 5 números:</label>
    <div class="inputs">
        <?php for($i=1; $i<=5; $i++): ?>
            <input type="number" name="num[]" placeholder="Número <?= $i ?>" required>
        <?php endfor; ?>
    </div>
    <input type="submit" value="Calcular" class="boton">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $numeros = $_POST['num'];
    $errores = Validator::validarArregloNumerico($numeros, ["N1","N2","N3","N4","N5"]);
    if (!empty($errores)) {
        foreach ($errores as $e) echo "<p class='error'>$e</p>";
        return;
    }
    $res = MathHelper::calcularEstadisticas($numeros);
    echo "<div class='resultado'>
            <h3>Resultados</h3>
            <p><strong>Media:</strong> {$res['media']}</p>
            <p><strong>Desviación estándar:</strong> {$res['desv']}</p>
            <p><strong>Mínimo:</strong> {$res['min']}</p>
            <p><strong>Máximo:</strong> {$res['max']}</p>
          </div>";
}
?>
<a href="index.php" class="boton">Volver al Menú</a>
<?php include 'footer.php'; ?>
</body>
</html>
