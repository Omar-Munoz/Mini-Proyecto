<?php
include 'utilities.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Potencias del Número</title>
<link rel="stylesheet" href="estilos.css">
</head>
<body class="potencias-fondo">
<div class="contenedor">
<h2>Generar las 15 primeras potencias</h2>
<form method="post">
    <label>Ingrese un número (1-9):</label>
    <input type="number" name="num" min="1" max="9" required>
    <input type="submit" value="Generar" class="boton">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"]=="POST"){
    $n = $_POST['num'];
    $error = Validator::validarCampo($n, "Número"); // <-- CORREGIDO
    if ($error) { echo "<p class='error'>$error</p>"; return; }
    $potencias = MathHelper::generarPotencias(intval($n));
echo "<div class='resultado'>
        <h3>Potencias de $n</h3>
        <ul>";
foreach($potencias as $exp => $val) {
    echo "<li>$n<sup>$exp</sup> = $val</li>";
}
echo "  </ul>
      </div>";

}
?>
</div>
<a href="index.php" class="boton">Volver al Menú</a>
<?php include 'footer.php'; ?>
</body>
</html>
