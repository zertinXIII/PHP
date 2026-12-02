<?php
    // =============================================================
    // BLOQUE 1 · PROCESAMIENTO VALIDACIÓN DE DATOS DEL FORMULARIO                              
    // =============================================================
    
    // variables para recoger los datos del formulario
    $texto = "";

    if ($_SERVER["REQUEST_METHOD"] === "POST") {

        // --- Recoger cada campo del formulario ---
        $texto = $_POST["texto"] ?? ""; // textarea
    }
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>text area </title>
    <link rel="stylesheet" href="../EJERCICIO 3_REGISTRO USUARIO/EJ 3_REGISTRO.css">
</head>
<body>
        <!-- ============================================================
        // BLOQUE 2 · PROCESAMIENTO Y PANTALLA DE RESULTADO                                     
        // ============================================================ -->
    <?php if ($_SERVER["REQUEST_METHOD"] == "POST") { ?>

            <!-- ============================================================ 
            //  2.1 PANTALLA: RESULTADO                                  
            // =========================================================== -->
                <div class="registro">
                <h1>INTRODUCIR TEXTO</h1>

                <?php
                 
                    // ----- (textarea) -----
                    if (!empty($texto)) {
                        echo "<p><b>Texto:</b> " . $texto . "</p>";
                    } else {
                        echo "<p><b>Texto:</b> Ninguna</p>";
                    }
                ?>

                <!-- Enlace para volver al formulario limpio -->
                <p><a href='../EJERCICIO 4_INTRODUCIR EN TEXT AREA/EJ 4_INTRODUCIR_TEXTO.php'>← Volver a rellenar el formulario</a></p>

            </div>  

            <!-- ======================================================
            //  BLOQUE 3 · PANTALLA DEL FORMULARIO (primera visita)  
            //  Aquí salimos de PHP para escribir HTML puro. 
            ====================================================== -->         
    <?php    } else {   ?>

        <h1>Introducir Texto</h1>

        <!-- action="" → página autoprocesada: se envía a sí misma -->
        <form action="" method="post">

            <!-- CAMPO: observaciones (textarea) -->
            <p><label for="texto">Texto:</label></p>
            <textarea name="texto" id="texto"></textarea>

            <!-- BOTÓN de envío -->
            <p><input type="submit" name="Enviar" value="Enviar"></p>

        </form>

    <?php } ?>

</body>
</html>