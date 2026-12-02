<?php
// Inicializamos variables para que existan siempre
$mes = ""; 
$dias = 0;
$mostrar_resultado = false;  // Bandera: ¿ya hay datos?

// Si el formulario se ha enviado por POST...
if ($_SERVER["REQUEST_METHOD"] === "POST") {   // Comprobamos el método HTTP

    $mes = strtolower($_POST["mes"]);   // Pasamos el mes a minúsculas

    // Switch para decidir los días según el mes
    switch ($mes) {
        case "enero": case "marzo": case "mayo": case "julio":
        case "agosto": case "octubre": case "diciembre":
            $dias = 31; // Meses de 31 días
            break;
        case "abril": case "junio": case "septiembre": case "noviembre":
            $dias = 30;  // Meses de 30 días
            break;
        case "febrero":
            $dias = 28; // Febrero (sin bisiesto)
            break;
        default:
            $dias = 0;                         
    }

    $mostrar_resultado = true;  // Activamos la bandera de resultado
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Calendario del mes</title>
    <link rel="stylesheet" href="EJ8_CALENDARIO.css">
</head>
<body>
    <h1>Calendario del mes</h1>

    <?php if (!$mostrar_resultado) { ?>  <!-- Si NO hay datos, mostramos el formulario -->

        <form action="" method="post">  <!-- action="" = se envía a sí mismo (autoprocesado) -->
            <label for="mes">Introduce un mes:</label>
            <input type="text" id="mes" name="mes" required>
            <input type="submit" value="Ver calendario">
        </form>

    <?php } else { ?>   <!-- Si SÍ hay datos, mostramos el resultado -->

        <?php if ($dias == 0) { ?>    <!-- Caso 1: mes no válido -->

            <p>Mes no válido. <a href="EJ8_CALENDARIO.php">Volver</a></p>

        <?php } else { ?>  <!-- Caso 2: mes válido -->

            <?php
            echo "<h2>" . htmlspecialchars($mes) . " (" . $dias . " días)</h2>";
            ?>
                    
            <table class="calendario">
                <tr>
                    <th>L</th><th>M</th><th>X</th><th>J</th><th>V</th><th>S</th><th>D</th>
                </tr>

                <?php
                // Empezamos en el día 1
                $dia = 1;

                // Mientras queden días por pintar...
                while ($dia <= $dias) {

                    echo "<tr>";   // Abrimos fila

                    // Pintamos hasta 7 celdas como máximo
                    for ($col = 0; $col < 7 && $dia <= $dias; $col++) {
                        echo "<td>$dia</td>";
                        $dia++;
                    }

                    echo "</tr>"; // Cerramos fila
                }
                ?>

            </table>   

            <p><a href="EJ8_MES_CALENDARIO.php">← Probar otro mes</a></p>

        <?php } ?>    <!-- Fin del if interno -->

    <?php } ?>      <!-- Fin del if/else principal -->
</body>
</html>