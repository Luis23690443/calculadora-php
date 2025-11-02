<html>
<head>
<title>Calcular</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<?php
if (isset($_REQUEST['radio1'])) {
    $op = $_REQUEST['radio1'];
    // obtener valores numéricos seguros
    $v1 = isset($_REQUEST['valor1']) ? (float) $_REQUEST['valor1'] : 0;
    $v2 = isset($_REQUEST['valor2']) ? (float) $_REQUEST['valor2'] : 0;

    if ($op == "suma") {
        $suma = $v1 + $v2;
        echo '<div class="result">La suma es: ' . htmlspecialchars($suma) . '</div>';
    } elseif ($op == "resta") {
        $resta = $v1 - $v2;
        echo '<div class="result">La resta es: ' . htmlspecialchars($resta) . '</div>';
    } elseif ($op == "multiplicar") {
        $mul = $v1 * $v2;
        echo '<div class="result">La multiplicación es: ' . htmlspecialchars($mul) . '</div>';
    } elseif ($op == "dividir") {
        if ($v2 == 0.0) {
            echo '<div class="result error">Error: división por cero.</div>';
        } else {
            $div = $v1 / $v2;
            echo '<div class="result">La división es: ' . htmlspecialchars($div) . '</div>';
        }
    } else {
        echo '<div class="result error">Operación no reconocida.</div>';
    }
} else {
    echo '<div class="result error">No se seleccionó ninguna operación.</div>';
}
?>
<br><br>
<a class="home-link" href="index.html">Inicio</a>
</body>
</html>