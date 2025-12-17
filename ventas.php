<?php
include 'utilities.php';
session_start();

$productos = ["Producto A", "Producto B", "Producto C", "Producto D", "Producto E"];
$vendedores = ["Vendedor 1", "Vendedor 2", "Vendedor 3", "Vendedor 4"];

// Inicializar ventas y vendedor actual si no existe
if (!isset($_SESSION["ventas"])) {
    $_SESSION["ventas"] = SalesHelper::inicializarVentas(count($productos), count($vendedores));
    $_SESSION["vendedorActual"] = 0;
}

// Guardar ventas ingresadas
if (isset($_POST["guardar"])) {
    $ventasIngresadas = $_POST["ventas"];
    $errores = Validator::validarArregloNumerico($ventasIngresadas, $productos);

    if (!empty($errores)) {
        echo "<div class='contenedor'><p class='error'>Corrige los siguientes errores:</p><ul>";
        foreach ($errores as $e) echo "<li>$e</li>";
        echo "</ul></div>";
    } else {
        $v = $_SESSION["vendedorActual"];
        foreach ($ventasIngresadas as $i => $valor) {
            $_SESSION["ventas"][$i][$v] = (float)$valor;
        }
        $_SESSION["vendedorActual"]++;
    }
}

// Determinar si mostrar resumen
$mostrarResumen = $_SESSION["vendedorActual"] >= count($vendedores);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Registro de Ventas por Vendedor</title>
<link rel="stylesheet" href="estilos.css">
</head>
<body class="ventas-fondo">
<div class="contenedor">
<h2>Ventas de Productos por Vendedor</h2>

<?php if (!$mostrarResumen): ?>
    <h3><?php echo $vendedores[$_SESSION['vendedorActual']]; ?></h3>
    <form method="post">
        <table border="1" align="center">
            <tr><th>Producto</th><th>Ventas (USD)</th></tr>
            <?php foreach ($productos as $i => $p): ?>
            <tr>
                <td><?= $p ?></td>
                <td><input type="number" name="ventas[<?= $i ?>]" step="0.01" required></td>
            </tr>
            <?php endforeach; ?>
        </table>
        <br>
        <input type="submit" name="guardar" value="Guardar" class="boton">
    </form>
    <p><i>Vendedor <?= $_SESSION["vendedorActual"]+1 ?> de <?= count($vendedores) ?></i></p>
<?php else: ?>
    <?php $totales = SalesHelper::calcularTotales($_SESSION["ventas"]); ?>
    <h3>Resumen de Ventas Totales (USD)</h3>
    <table border="1" align="center">
        <tr>
            <th>Producto</th>
            <?php foreach ($vendedores as $v): ?><th><?= $v ?></th><?php endforeach; ?>
            <th>Total Producto</th>
        </tr>
        <?php foreach ($productos as $i => $p): ?>
        <tr>
            <td><?= $p ?></td>
            <?php foreach ($_SESSION["ventas"][$i] as $valor): ?>
                <td>$<?= number_format($valor, 2) ?></td>
            <?php endforeach; ?>
            <td><b>$<?= number_format($totales['porProducto'][$i], 2) ?></b></td>
        </tr>
        <?php endforeach; ?>
        <tr>
            <td><b>Total Vendedor</b></td>
            <?php foreach ($totales['porVendedor'] as $tv): ?>
                <td><b>$<?= number_format($tv, 2) ?></b></td>
            <?php endforeach; ?>
            <td><b>$<?= number_format($totales['general'], 2) ?></b></td>
        </tr>
    </table>
    <br>
    <form method="post"><input type="submit" name="reiniciar" value="Reiniciar" class="boton"></form>
<?php endif; ?>

<a href="index.php" class="boton">Volver al Menú</a>
</div>
<?php
// Reiniciar sesión
if (isset($_POST["reiniciar"])) {
    session_destroy();
    header("Location: ".$_SERVER["PHP_SELF"]);
    exit();
}
?>
<?php include 'footer.php'; ?>
</body>
</html>
