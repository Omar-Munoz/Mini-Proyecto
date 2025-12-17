<?php include 'utilities.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8"><title>Problema 3</title>
<link rel="stylesheet" href="estilos.css"></head>
<body class="parimpar-fondo">
<h2>Problema 3: Suma de pares e impares (1 a 200)</h2>
<form method="post">
    <p>Calcula la suma de los números pares o impares comprendidos entre 1 y 200.</p>
    <button type="submit" name="pares" class="boton">Calcular suma de pares</button>
    <button type="submit" name="impares" class="boton">Calcular suma de impares</button>
</form>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tipo = isset($_POST['pares']) ? 'pares' : 'impares';
    $res = MathHelper::sumaHasta(200, $tipo);
    echo "<div class='resultado'>
            <h3>Resultado</h3>
            <p><strong>Suma de $tipo:</strong> {$res['bucle']}</p>
          </div>";
}
?>
<a href="index.php" class="boton">Volver al Menú</a>
<?php include 'footer.php'; ?>
</body></html>
