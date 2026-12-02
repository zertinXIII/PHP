<?php
// ============================================================
// 1. DATOS
// ============================================================

$verbos = array(
    array("es" => "ir",    "inf" => "go",  "pas" => "went",  "part" => "gone"),
    array("es" => "ver",   "inf" => "see", "pas" => "saw",   "part" => "seen"),
    array("es" => "comer", "inf" => "eat", "pas" => "ate",   "part" => "eaten"),
);

// ============================================================
// 2. VARIABLES CON VALORES INICIALES
// ============================================================

$aciertos  = 0;      // contador de aciertos
$fallos    = 0;      // contador de fallos
$preguntas = 0;      // contador de preguntas contestadas
$indice    = 0;      // posición del verbo actual dentro de $verbos
$mensaje   = "";     // mensaje a mostrar (Correcto / Incorrecto / Aviso)
$terminar  = false;  // bandera: ¿ha pulsado Finalizar?

// ============================================================
// 3. PROCESAMIENTO (patrón autoprocesado)
// ============================================================
// El if solo se ejecuta cuando el usuario ENVÍA el formulario.

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // --------------------------------------------------------
    // 3.1. Recuperar el estado que venía en los campos ocultos
    // --------------------------------------------------------
    // Como PHP no recuerda nada entre peticiones, enviamos los 
    // contadores y el índice en inputs tipo "hidden" del formulario,
    // y aquí los recuperamos. Los convertimos a entero por seguridad.
    // --------------------------------------------------------
    $aciertos  = (int)$_POST["aciertos"];
    $fallos    = (int)$_POST["fallos"];
    $preguntas = (int)$_POST["preguntas"];
    $indice    = (int)$_POST["indice"];

    // --------------------------------------------------------
    // 3.2. ¿Qué botón ha pulsado?
    // --------------------------------------------------------
    
    if (isset($_POST["finalizar"])) {

        // El usuario quiere terminar → activamos la bandera
        
        $terminar = true;

    } else {

        // ----------------------------------------------------
        // 3.3. Recoger y limpiar las respuestas del usuario
        // ----------------------------------------------------
        
        $inf  = strtolower(trim($_POST["inf"]));
        $pas  = strtolower(trim($_POST["pas"]));
        $part = strtolower(trim($_POST["part"]));

        // ----------------------------------------------------
        // 3.4. Validación: ¿ha rellenado todos los campos?
        // ----------------------------------------------------
        // Si algún campo está vacío, no contamos la pregunta
        // (ni acierto ni fallo), solo mostramos un aviso.
        // ----------------------------------------------------
        if ($inf === "" || $pas === "" || $part === "") {
            $mensaje = "Rellena las tres formas antes de comprobar";
        } else {

            // ------------------------------------------------
            // 3.5. Comparar con el verbo correcto
            // ------------------------------------------------
            // $verbos[$indice] devuelve el array del verbo actual.
            // Ejemplo si $indice = 1: array("es"=>"ver","inf"=>"see",...)
            // ------------------------------------------------
            $v_actual = $verbos[$indice];

            // Sumamos una pregunta hecha (aunque falle)
            $preguntas++;

            // Comparación estricta === (valor y tipo)
            if ($inf === $v_actual["inf"] &&
                $pas === $v_actual["pas"] &&
                $part === $v_actual["part"]) {

                $aciertos++;
                $mensaje = "Correcto";

            } else {
                $fallos++;
                $mensaje = "Incorrecto. Era: " . $v_actual["inf"] . " - "
                         . $v_actual["pas"] . " - " . $v_actual["part"];
            }

            // ------------------------------------------------
            // 3.6. Avanzar al siguiente verbo
            // ------------------------------------------------
            // El operador % (módulo) hace que al llegar al final
            // vuelva a 0 automáticamente.
            //   $indice = 0 → (0+1)%3 = 1
            //   $indice = 1 → (1+1)%3 = 2
            //   $indice = 2 → (2+1)%3 = 0  ← vuelve al principio
            // ------------------------------------------------
            $indice = ($indice + 1) % count($verbos);
        }
    }
}

// ============================================================
// 4. CÁLCULOS FINALES (fuera del if, siempre se ejecutan)
// ============================================================
// El porcentaje se calcula siempre, tanto si ha terminado como
// si no. Se muestra solo cuando pulsa Finalizar.
//
// Cuidado: no se puede dividir entre 0. Si aún no ha contestado
// ninguna pregunta, el porcentaje queda en 0.
// ============================================================
$porcentaje = 0;
if ($preguntas > 0) {
    $porcentaje = round(($aciertos / $preguntas) * 100, 1);
}
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Verbos irregulares</title>
    <link rel="stylesheet" href="/FORMULARIOS CSS/ESTILO.css">
</head>
<body>
<div class="caja">

<?php
// ============================================================
// 5. SALIDA HTML (con if/else según la bandera)
// ============================================================
// Dos pantallas posibles según $terminar:
//   - false → mostramos el JUEGO (formulario + marcador)
//   - true  → mostramos las ESTADÍSTICAS FINALES
//
// Este patrón (bandera + if/else) sirve para CUALQUIER ejercicio
// autoprocesado: "primera pantalla" y "pantalla de resultado".
// ============================================================

if ($terminar) {
    // --------------------------------------------------------
    // 5.1. PANTALLA DE ESTADÍSTICAS FINALES
    // --------------------------------------------------------
    ?>

    <h1>Estadísticas finales</h1>

    <?php
    // Aquí usamos echo para meter variables en el HTML.
    // El texto va entre comillas dobles para que las variables
    // se sustituyan automáticamente ($preguntas, $aciertos...).
    echo "<p>Preguntas: $preguntas</p>";
    echo "<p>Aciertos: $aciertos</p>";
    echo "<p>Fallos: $fallos</p>";
    echo "<p>Porcentaje: $porcentaje %</p>";
    ?>

    <p><a href="EJ 1_VERBOS_IRREGULARES.php">Volver a jugar</a></p>

    <?php
} else {
    // --------------------------------------------------------
    // 5.2. PANTALLA DEL JUEGO
    // --------------------------------------------------------
    ?>

    <h1>Verbos irregulares</h1>

    <?php
    // Mensaje de la jugada anterior (solo si existe)
    if ($mensaje !== "") {
        echo "<p>$mensaje</p>";
    }

    // Marcador actual
    echo "<p>Aciertos: $aciertos | Fallos: $fallos | Preguntas: $preguntas</p>";

    // Verbo que toca traducir.
    // $verbos[$indice] devuelve el array del verbo actual.
    // ["es"] accede al valor de la clave "es" (el texto en español).
    echo "<p>Traduce: <b>" . $verbos[$indice]["es"] . "</b></p>";
    ?>

    <!-- ==================================================== -->
    <!-- FORMULARIO                                          -->
    <!-- ==================================================== -->
    <form method="post">

        <?php
        // ----------------------------------------------------
        // 5.3. CAMPOS OCULTOS
        // ----------------------------------------------------
        // Sirven para transportar el estado (aciertos, fallos,
        // preguntas, índice) entre cada envío del formulario.
        // El usuario no los ve, pero se envían igual que los
        // demás campos.
        //
        // Si no pusiéramos estos campos, cada vez que el usuario
        // pulsa "Comprobar", PHP empezaría de cero y perderíamos
        // todas las estadísticas.
        // ----------------------------------------------------
        echo "<input type='hidden' name='aciertos'  value='$aciertos'>";
        echo "<input type='hidden' name='fallos'    value='$fallos'>";
        echo "<input type='hidden' name='preguntas' value='$preguntas'>";
        echo "<input type='hidden' name='indice'    value='$indice'>";
        ?>

        <!-- ================================================ -->
        <!-- CAMPOS DE TEXTO                                  -->
        <!-- ================================================ -->
        <!-- NO llevan "required": así el usuario puede pulsar
             Finalizar sin rellenar nada. La validación se hace
             en PHP, no en el navegador.                          -->
        <label for="inf">Infinitivo:</label>
        <input type="text" id="inf" name="inf">

        <label for="pas">Pasado:</label>
        <input type="text" id="pas" name="pas">

        <label for="part">Participio:</label>
        <input type="text" id="part" name="part">

        <!-- ================================================ -->
        <!-- BOTONES                                          -->
        <!-- ================================================ -->
        <!-- Comprobar: submit normal. NO lleva name, porque no
             necesitamos saber si se ha pulsado: si llega el
             formulario sin el campo "finalizar", es que se ha
             pulsado este.                                     -->
        <input type="submit" value="Comprobar">

        <!-- Finalizar: SÍ lleva name="finalizar". Al pulsarlo,
             ese campo viaja al servidor y podemos detectarlo con
             isset($_POST["finalizar"]).                        -->
        <button type="submit" name="finalizar" value="1">Finalizar</button>

    </form>

    <?php
}
?>

</div>
</body>
</html>