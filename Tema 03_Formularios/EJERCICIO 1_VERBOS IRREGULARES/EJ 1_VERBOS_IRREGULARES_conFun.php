<?php
// ============================================================
// 0. INCLUIR LAS FUNCIONES
// ============================================================
require "./funciones.php";

// ============================================================
// 1. DATOS
// ============================================================
$verbos = cargarVerbos();  // Array con los verbos
$total  = count($verbos);  // Número total de verbos 

// ============================================================
// 2. VARIABLES CON VALORES INICIALES
// ============================================================
$aciertos  = 0;
$fallos    = 0;
$preguntas = 0;
$indice    = 0;
$mensaje   = "";
$terminar  = false;

// ============================================================
// 3. PROCESAMIENTO
// ============================================================

// ------------------------------------------------------------
// 3.1. ¿Nos han enviado el formulario?
// ------------------------------------------------------------
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // 3.1.1 Recuperamos estado de los campos ocultos
    $aciertos  = (int)$_POST["aciertos"];
    $fallos    = (int)$_POST["fallos"];
    $preguntas = (int)$_POST["preguntas"];
    $indice    = (int)$_POST["indice"];

    // 3.1.2 Limpiamos respuestas
    $inf  = strtolower(trim($_POST["inf"]));
    $pas  = strtolower(trim($_POST["pas"]));
    $part = strtolower(trim($_POST["part"]));

    // 3.1.3 Validación: si campos vacíos → NO SE AVANZA
    if ($inf === "" || $pas === "" || $part === "") {
        $mensaje = "¡¡¡ Debes rellenar los 3 campos !!!";
    } else {

        // Comparamos con la FUNCIÓN
        $v_actual = $verbos[$indice];
        $preguntas++;

        if (comprobarRespuesta($inf, $pas, $part, $v_actual)) {
            $aciertos++;
        } else {
            $fallos++;
        }

        // Avanzar al siguiente verbo
        $indice++;

        // ¿Ya hemos contestado todos?
        if ($indice >= $total) {
            $terminar = true;
        }
    }
}

// ============================================================
// 4. CÁLCULOS FINALES
// ============================================================
$porcentaje = calcularPorcentaje($aciertos, $preguntas);
?>


<!-- ============================================================
    5. PANTALLA FINAL
============================================================ -->

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Verbos irregulares</title>
    <link rel="stylesheet" href="../EJERCICIO 1_VERBOS IRREGULARES/FORMULARIOS.css">
</head>

<body>

    <div class="caja">

        <?php if ($terminar) { ?>

            <!-- ============================================================
                PANTALLA DE RESULTADOS FINALES
            ============================================================ -->

                <h1>Estadísticas finales</h1>

                <?php
                echo "<p>Preguntas: $preguntas</p>";
                echo "<p>Aciertos: $aciertos</p>";
                echo "<p>Fallos: $fallos</p>";
                echo "<p>Porcentaje: $porcentaje %</p>";
                echo "<p><a href='../EJERCICIO 1_VERBOS IRREGULARES/EJ 1_VERBOS_IRREGULARES_conFun.php'>← Volver a rellenar el formulario</a></p>";
                ?>

            </div>
   
        <?php } else { ?>

            <!-- ============================================================
                PANTALLA DEL JUEGO (verbo actual)
            ============================================================ -->
            
            <div class="juego">

                <h1>Verbos irregulares</h1>

                <h1>Verbo: <?php echo $verbos[$indice]["es"]; ?></h1>

                <?php
                // Mostrar el mensaje de error si no se han rellenado los 3 campos
                if ($mensaje !== "") {
                    echo "<p class='mensaje'>$mensaje</p>";
                }
                ?>

            </div>
    

            <!-- ============================================================
                FORMULARIO DEL VERBO ACTUAL
            ============================================================ -->
            <form method="post">

                <?php
                // Campos ocultos para mantener el estado entre envíos
                echo pintarCamposOcultos($aciertos, $fallos, $preguntas, $indice);
                ?>

                <label for="inf">Infinitivo:</label>
                <input type="text" id="inf" name="inf">

                <label for="pas">Pasado:</label>
                <input type="text" id="pas" name="pas">

                <label for="part">Participio:</label>
                <input type="text" id="part" name="part">

                <input type="submit" value="Siguiente">
            </form>

    
        <?php } ?>

    </div>

</body>
</html>