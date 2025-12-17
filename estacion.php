<?php include 'utilities.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Estación del Año</title>
<link rel="stylesheet" href="estilos.css">
</head>
<body class="estacion-fondo">
<div class="contenedor">
<h2>Determinar la Estación del Año</h2>
<form method="post">
    <label>Ingrese una fecha:</label>
    <input type="date" name="fecha" required>
    <input type="submit" value="Calcular" class="boton">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"]=="POST"){
    $fecha = $_POST['fecha'];
    if (Validator::esVacio($fecha)) { echo "<p class='error'>Ingrese una fecha válida.</p>"; return; }
    $est = GeneralHelper::obtenerEstacion($fecha);
    $imagenEstacion = '';
    switch(strtolower($est)) {
        case 'primavera': $imagenEstacion = 'imagenes/primavera.jpg'; break;
        case 'verano':    $imagenEstacion = 'imagenes/verano.jpg'; break;
        case 'otoño':     $imagenEstacion = 'imagenes/otonio.jpg'; break;
        case 'invierno':  $imagenEstacion = 'imagenes/invierno.jpg'; break;
    }

    echo "<div class='resultado'>
            <h3>La estación del día ".date("d-m-Y",strtotime($fecha))." es: $est</h3>";
    if($imagenEstacion) {
        echo "<img src='$imagenEstacion' alt='$est' style='margin-top:15px; max-width:100%; border-radius:8px;'>";
    }
    echo "</div>";
}
?>

</div>
<a href="index.php" class="boton">Volver al Menú</a>
<?php include 'footer.php'; ?>
</body></html>
