<?php include 'utilities.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Distribución de Presupuesto</title>
<link rel="stylesheet" href="estilos.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="presupuesto-fondo">
<div class="contenedor">
<h2>Distribución del Presupuesto Anual del Hospital</h2>
<form method="post">
    <label>Ingrese el presupuesto total ($):</label>
    <input type="number" name="total" step="0.1" required>
    <input type="submit" value="Calcular Distribución" class="boton">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"]=="POST"){
    $total = $_POST['total'];
    $error = Validator::validarCampo($total, "Presupuesto total");
    if ($error) { echo "<p class='error'>$error</p>"; return; }
    $distribucion = MathHelper::calcularDistribucion($total);
    echo "<h3>Distribución del presupuesto total de $" . number_format($total,2) . "</h3>";
    echo "<table border='1' align='center'><tr><th>Área</th><th>Porcentaje</th><th>Monto</th></tr>";
    foreach($distribucion as $area=>$monto) echo "<tr><td>$area</td><td>".($monto/$total*100)."%</td><td>$".number_format($monto,2)."</td></tr>";
    echo "</table>";
    $valores = array_map(fn($v)=>$v/$total*100,$distribucion);
    echo "<canvas id='grafica' width='1950' height='300'></canvas>
    <script>
    const ctx = document.getElementById('grafica');
    new Chart(ctx,{type:'pie',data:{labels:Object.keys(".json_encode($distribucion)."),datasets:[{data:[".implode(',',$valores)."],backgroundColor:['#42a5f5','#66bb6a','#ffca28']}]},options:{responsive:false,plugins:{legend:{position:'bottom'}}}});
    </script>";
}
?>

</div>
<a href="index.php" class="boton">Volver al Menú</a>
<?php include 'footer.php'; ?>
</body></html>
