<?php
    // ============================================================
    //  1. DATOS DE FORMULARIO
    // ============================================================

    $nombre = "";
    $direccion = "";
    $fecha_nacimiento = "";
    $sexo = "";
    $idiomas = array();
    $nacionalidad = "";
    $aficiones = array();

    // ----- Recogida de datos del formulario -----+
    
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $nombre = $_POST["nombre"] ?? "";
        $direccion = $_POST["direccion"] ?? "";
        $fecha_nacimiento = $_POST["fecha_nac"] ?? "";
        $sexo = $_POST["sexo"] ?? ""; 
        $idiomas = $_POST["idiomas"] ?? array();
        $nacionalidad = $_POST["nacionalidad"] ?? "";
        $aficiones = $_POST["aficiones"] ?? array();
     
    }
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de usuario</title>
    <link rel="stylesheet" href="../EJERCICIO 3_REGISTRO USUARIO/EJ 3_REGISTRO.css">
</head>
    
<body>
    <!-- ============================================================
    //  2.1 PANTALLA: RESULTADO
    // =========================================================== -->  
    
    <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
    ?>

        <div class="registro">
            <h1>REGISTRO DE USUARIO</h1>
            <p><b>Nombre:</b> <?php echo $nombre; ?></p>
            <p><b>Dirección:</b> <?php echo $direccion; ?></p>

            <?php
                // Fecha de nacimiento
                if (!empty($fecha_nacimiento)) {
                    echo "<p><b>Nacido el:</b> " . $fecha_nacimiento . "</p>";
                } else {
                    echo "<p><b>Fecha de nacimiento:</b> No seleccionada</p>";
                }

                // Idiomas (checkboxes → array)
                if (count($idiomas) > 0) {
                    echo "<p><b>Idiomas:</b></p><ul>";
                    foreach ($idiomas as $idioma) {
                        echo "<li>" . $idioma . "</li>";
                    }
                    echo "</ul>";
                } else {
                    echo "<p><b>Idiomas:</b> No seleccionados</p>";
                }

                // Sexo (radio)
                if (!empty($sexo)) {
                    echo "<p><b>Sexo:</b> " . $sexo . "</p>";
                } else {
                    echo "<p><b>Sexo:</b> No seleccionado</p>";
                }

                // Nacionalidad (select simple)
                if (!empty($nacionalidad)) {
                    echo "<p><b>Nacionalidad:</b> " . $nacionalidad . "</p>";
                } else {
                    echo "<p><b>Nacionalidad:</b> No seleccionada</p>";
                }

                // Aficiones (select multiple → array)
                if (count($aficiones) > 0) {
                    echo "<p><b>Aficiones:</b></p><ul>";
                    foreach ($aficiones as $aficion) {
                        echo "<li>" . $aficion . "</li>";
                    }
                    echo "</ul>";
                } else {
                    echo "<p><b>Aficiones:</b> No seleccionadas</p>";
                }
            
            ?>

            <p><a href="../EJERCICIO 3_REGISTRO USUARIO/EJ 3_REGISTRO_USUARIO_CV.php"> ←Volver al formulario</a></p>

        </div>

    <?php
        } else {
    ?>

        <!-- ============================================================
        //  2.2 PANTALLA: FORMULARIO
        // =========================================================== -->

        <h1>Formulario de registro de usuario</h1>
        <form action="" method="post">

            <!-- NOMBRE -->
            <label for="nombre">Nombre:</label>
            <input type="text" name="nombre" id="nombre" required><br><br>
        
            <!-- DIRECCIÓN -->
            <label for="direccion">Dirección:</label>
            <input type="text" name="direccion" id="direccion" required><br><br> 

            <!-- FECHA DE NACIMIENTO -->
            <label for="fecha_nac">Fecha de nacimiento:</label>
            <input type="date" name="fecha_nac" id="fecha_nac" required><br><br>
            
            <!-- SEXO -->
            <label>Sexo:</label>
            <input type="radio" name="sexo" value="Masculino"> Masculino
            <input type="radio" name="sexo" value="Femenino"> Femenino<br><br>

            <!-- IDIOMAS -->
            <label>Idiomas:</label>
            <input type="checkbox" name="idiomas[]" value="Español"> Español
            <input type="checkbox" name="idiomas[]" value="Inglés"> Inglés
            <input type="checkbox" name="idiomas[]" value="Francés"> Francés<br><br>

            <!-- NACIONALIDAD -->
            <label for="nacionalidad">Nacionalidad:</label>
            <select name="nacionalidad" id="nacionalidad">
                <option value="">Seleccione</option>
                <option value="Española">Española</option>
                <option value="Francesa">Francesa</option>
                <option value="Italiana">Italiana</option>
            </select><br><br>

            <!-- AFICIONES -->
            <label for="aficiones">Aficiones:</label>
            <select name="aficiones[]" id="aficiones" multiple>
                <option value="Deporte">Deporte</option>
                <option value="Música">Música</option>
                <option value="Lectura">Lectura</option>
                <option value="Viajar">Viajar</option>
            </select><br><br>


            <!-- BOTON DE ENVIO -->
            <p><input type="submit" name="Enviar" value="Enviar"></p>

        </form>

    <?php
        }
    ?>

    
</body>
</html>