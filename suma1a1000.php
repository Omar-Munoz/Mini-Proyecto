<?php include 'utilities.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Problema 5 - Suma 1 a 1000</title>
<link rel="stylesheet" href="estilos.css">
</head>
<body class="suma1-fondo">
<h2>Problema 5: Suma de los números del 1 al 1,000</h2>
<form method="post">
    <input type="submit" value="Calcular" class="boton">
</form>

<?php
if ($_SERVER['REQUEST_METHOD']=='POST'){
    $res = MathHelper::sumaHasta(1000);
    echo "<div class='resultado'>
            <h3>Resultados</h3>
            <p><strong>Suma (bucle):</strong> {$res['bucle']}</p>
            <p><strong>Suma (fórmula n(n+1)/2):</strong> {$res['formula']}</p>
            <hr><p><em>Comprobación:</em> Ambas metodologías producen <strong>{$res['formula']}</strong>.</p>
          </div>";
}
?>
<a href="index.php" class="boton">Volver al Menú</a>
<?php include 'footer.php'; ?>
</body></html>
