<?php include 'utilities.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Problema 2</title>
<link rel="stylesheet" href="estilos.css"></head>
<body class="multiplos4-fondo">
<h2>Problema 2: Múltiplos de 4</h2>
<form method="post">
    <label>Ingrese N (cantidad de múltiplos):</label>
    <input type="number" name="n" required>
    <button type="submit" class="boton">Calcular</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $n = $_POST['n'];
    $error = Validator::validarCampo($n, "Cantidad de múltiplos");
    if ($error) { echo "<p class='error'>$error</p>"; return; }
    $multiplos = MathHelper::obtenerMultiplos(4, intval($n));
    echo "<div class='resultado'><h3>Primeros $n múltiplos de 4</h3>";
    foreach ($multiplos as $i => $v) echo "<p>4 × ".($i+1)." = $v</p>";
    echo "</div>";
}
?>
<a href="index.php" class="boton">Volver al Menú</a>
<?php include 'footer.php'; ?>
</body></html>
