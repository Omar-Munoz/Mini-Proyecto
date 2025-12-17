<?php
require 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\IOFactory;

/* ======================================================
    CLASE: VALIDATOR
   ====================================================== */
class Validator {
    // Comprueba si un campo está vacío
    public static function esVacio($valor) {
        return trim($valor) === '' || $valor === null;
    }

    // Comprueba si es numérico
    public static function esNumero($valor) {
        return is_numeric($valor);
    }

    // Comprueba si es negativo
    public static function esNegativo($valor) {
        return self::esNumero($valor) && $valor < 0;
    }

    //  Validación genérica con retroalimentación en el formulario
    public static function validarCampo($valor, $nombreCampo = '') {
        if (self::esVacio($valor)) {
            return "Error: el campo '$nombreCampo' está vacío.";
        }
        if (!self::esNumero($valor)) {
            return "Error: el campo '$nombreCampo' debe contener solo números.";
        }
        if (self::esNegativo($valor)) {
            return "Error: el campo '$nombreCampo' no puede ser negativo.";
        }
        return null;
    }

    //  Validar arreglo de campos numéricos y retornar errores específicos
    public static function validarArregloNumerico($valores, $nombres = []) {
        $errores = [];
        foreach ($valores as $i => $v) {
            $nombreCampo = isset($nombres[$i]) ? $nombres[$i] : "Campo ".($i+1);
            $error = self::validarCampo($v, $nombreCampo);
            if ($error) $errores[$i] = $error;
        }
        return $errores;
    }
}

/* ======================================================
    CLASE: MATHHELPER
   ====================================================== */
class MathHelper {
    // Cálculo general de estadísticas
    public static function calcularEstadisticas($numeros) {
        $numeros = array_map('floatval', $numeros);
        $media = array_sum($numeros) / count($numeros);
        $sumatoria = array_reduce($numeros, fn($carry, $n) => $carry + pow($n - $media, 2), 0);
        $desv = sqrt($sumatoria / count($numeros));
        return [
            'media' => round($media, 2),
            'desv' => round($desv, 2),
            'min' => min($numeros),
            'max' => max($numeros)
        ];
    }

    // Unifica cálculos de suma hasta N y de pares/impares
    public static function sumaHasta($n, $tipo = 'todos') {
        $suma = 0;
        for ($i = 1; $i <= $n; $i++) {
            if ($tipo === 'pares' && $i % 2 !== 0) continue;
            if ($tipo === 'impares' && $i % 2 === 0) continue;
            $suma += $i;
        }
        $sumaFormula = ($tipo === 'todos') ? ($n * ($n + 1)) / 2 : null;
        return ['bucle' => $suma, 'formula' => $sumaFormula];
    }

    // Obtener múltiplos
    public static function obtenerMultiplos($n, $limite) {
        return array_map(fn($i) => $n * $i, range(1, $limite));
    }

    // Distribución porcentual del presupuesto
    public static function calcularDistribucion($total, $porcentajes = [
        "Ginecología" => 0.40,
        "Traumatología" => 0.35,
        "Pediatría" => 0.25
    ]) {
        $resultado = [];
        foreach ($porcentajes as $area => $p) {
            $resultado[$area] = $total * $p;
        }
        return $resultado;
    }

    // Potencias
    public static function generarPotencias($n, $limite = 15) {
        $resultados = [];
        for ($i = 1; $i <= $limite; $i++) $resultados[$i] = pow($n, $i);
        return $resultados;
    }
}

/* ======================================================
    CLASE: GENERALHELPER
   ====================================================== */
class GeneralHelper {
    // Clasificación por edades
    public static function clasificarEdades($edades) {
        $categorias = ["Niño" => 0, "Adolescente" => 0, "Adulto" => 0, "Adulto Mayor" => 0];
        foreach ($edades as $e) {
            if ($e <= 12) $categorias["Niño"]++;
            elseif ($e <= 17) $categorias["Adolescente"]++;
            elseif ($e <= 64) $categorias["Adulto"]++;
            else $categorias["Adulto Mayor"]++;
        }
        return $categorias;
    }

    // Determinar estación del año
    public static function obtenerEstacion($fecha) {
        $d = date("d", strtotime($fecha));
        $m = date("m", strtotime($fecha));

        if (($m == 12 && $d >= 21) || ($m <= 3 && $d <= 20)) return "Verano";
        if (($m == 3 && $d >= 21) || ($m <= 6 && $d <= 21)) return "Otoño";
        if (($m == 6 && $d >= 22) || ($m <= 9 && $d <= 22)) return "Invierno";
        return "Primavera";
    }
}

/* ======================================================
    CLASE: SALESHELPER
   ====================================================== */
class SalesHelper {
    public static function inicializarVentas($numProductos = 5, $numVendedores = 4) {
        return array_fill(0, $numProductos, array_fill(0, $numVendedores, 0));
    }

    public static function calcularTotales($ventas) {
        $numProductos = count($ventas);
        $numVendedores = count($ventas[0]);
        $totalPorProducto = array_fill(0, $numProductos, 0);
        $totalPorVendedor = array_fill(0, $numVendedores, 0);
        $totalGeneral = 0;

        for ($i = 0; $i < $numProductos; $i++) {
            for ($j = 0; $j < $numVendedores; $j++) {
                $valor = $ventas[$i][$j];
                $totalPorProducto[$i] += $valor;
                $totalPorVendedor[$j] += $valor;
                $totalGeneral += $valor;
            }
        }
        return [
            'porProducto' => $totalPorProducto,
            'porVendedor' => $totalPorVendedor,
            'general' => $totalGeneral
        ];
    }
}
?>
