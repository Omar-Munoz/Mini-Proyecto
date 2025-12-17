<?php include 'utilities.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Problema 4</title>
<link rel="stylesheet" href="estilos.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="edades-fondo">
<h2>Problema 4: Clasificación de Edades</h2>
<form method="post">
    <label>Ingrese 5 edades:</label>
    <div class="inputs">
        <?php for($i=1;$i<=5;$i++): ?>
            <input type="number" name="edades[]" placeholder="Edad <?= $i ?>" required>
        <?php endfor; ?>
    </div>
    <button type="submit" class="boton">Clasificar</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"]=="POST"){
    $edades = $_POST['edades'];
    $errores = Validator::validarArregloNumerico($edades, ["Edad1","Edad2","Edad3","Edad4","Edad5"]);
    if (!empty($errores)) {
        foreach ($errores as $e) echo "<p class='error'>$e</p>";
        return;
    }
    $categorias = GeneralHelper::clasificarEdades($edades);
    echo "<div class='resultado'><h3>Clasificación</h3>";
    foreach($edades as $e){
        if ($e<=12) $cat="Niño";
        elseif ($e<=17) $cat="Adolescente";
        elseif ($e<=64) $cat="Adulto";
        else $cat="Adulto Mayor";
        echo "<p>Edad $e → $cat</p>";
    }
    echo "<h4>Estadísticas:</h4>";
    foreach($categorias as $k=>$v) echo "<p>$k: $v</p>";
    $categorias_json = json_encode($categorias);
    echo "<h3>Gráfico de Clasificación</h3>
        <canvas id='grafico'></canvas>
        <script>
        const categorias = $categorias_json;
        const ctx = document.getElementById('grafico').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: Object.keys(categorias),
                datasets: [{
                    label: 'Número de personas',
                    data: Object.values(categorias),
                    backgroundColor: ['#3498db','#2ecc71','#f39c12','#e74c3c'],
                    borderWidth: 1
                }]
            },
            options: { scales:{y:{beginAtZero:true}} }
        });
        </script>";
    echo "</div>";
}
?>
<a href="index.php" class="boton">Volver al Menú</a>
<?php include 'footer.php'; ?>
</body>
</html>
