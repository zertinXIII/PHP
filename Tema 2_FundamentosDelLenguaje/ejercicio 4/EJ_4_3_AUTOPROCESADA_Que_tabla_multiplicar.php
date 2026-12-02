<?php
// ============================================================
// VARIABLES
// ============================================================
$numero            = "";       // número que escribirá el usuario
$mostrar_resultado = false;    // bandera: ¿ya hay datos?

// ============================================================
// PROCESAMIENTO
// ============================================================
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $numero = (int) $_POST["tabla"];   // recogemos el número y lo forzamos a entero

    $mostrar_resultado = true;         // activamos la bandera
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tabla de multiplicar</title>
    <link rel="stylesheet" href="/FORMULARIOS CSS/FORMULARIOS.css">
</head>
<body>
    <h1>Tabla de multiplicar</h1>
    <div class="contenedor">

        <?php if (!$mostrar_resultado) { ?>
            <!-- ---------- FORMULARIO ---------- -->
            <h2>¿Qué tabla quieres ver?</h2>

            <form action="" method="post">
                <label for="tabla">Introduce un número del 1 al 10:</label>
                <br><br>
                <input type="number" id="tabla" name="tabla" min="1" max="10" required>
                <input type="submit" value="Ver Tabla">
            </form>

        <?php } else { ?>
            <!-- ---------- RESULTADO ---------- -->

            <?php
            // Validamos que el número esté entre 1 y 10
            if ($numero >= 1 && $numero <= 10) {

                // Abrimos la tabla HTML
                echo "<table class='tabla'>";

                // Fila de encabezado, ocupa las 2 columnas
                echo "<tr><th colspan='2'>Tabla del $numero</th></tr>";

                // Bucle for: $j va del 1 al 10
                for ($j = 1; $j <= 10; $j++) {

                    $resultado = $numero * $j;   // calculamos la multiplicación

                    echo "<tr>";
                    echo "<td>$numero x $j</td>";   // operación
                    echo "<td>$resultado</td>";     // resultado
                    echo "</tr>";
                }

                echo "</table>";

            } else {
                // Si el número no está entre 1 y 10
                echo "<p>Número fuera de rango. Debe ser del 1 al 10.</p>";
            }
            ?>

            <p><a href="EJ_4_3_AUTOPROCESADA_Que_tabla_multiplicar.php">← Volver al formulario</a></p>

        <?php } ?>

    </div>
</body>
</html>