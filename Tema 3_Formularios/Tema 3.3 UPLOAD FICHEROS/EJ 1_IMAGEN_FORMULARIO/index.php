<?php
    // ============================================================
    //  1. DATOS DE FORMULARIO
    // ============================================================
   
    $nombre = "";
    $apellido = "";
    $fecha_nacimiento = "";
    $sexo = "";
    $idiomas = array();
    $nacionalidad = "";
    $aficiones = array();

    // Aquí guardaremos el nombre final del fichero subido (con la ruta img/...)
    $nombreFichero = "";

    // ----- Recogida de datos del formulario -----
    // Solo entramos aquí si el usuario ha enviado el formulario por POST.
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        // Recogemos cada campo del formulario. El operador ?? devuelve ""
        // (o array() en los múltiples) si el campo no existe.
        $nombre = $_POST["nombre"] ?? "";
        $apellido = $_POST["apellido"] ?? "";   
        $fecha_nacimiento = $_POST["fecha_nac"] ?? "";
        $sexo = $_POST["sexo"] ?? "";
        $idiomas = $_POST["idiomas"] ?? array();
        $nacionalidad = $_POST["nacionalidad"] ?? "";
        $aficiones = $_POST["aficiones"] ?? array();

        // ----- Subida de la imagen -----
        // $_FILES contiene la info del archivo subido. Si existe 'imagen',
        if (isset($_FILES['imagen'])) {

            // Comprobamos que el tipo MIME del archivo sea una imagen válida:
            // image/gif para .gif, e image/jpeg / image/jpg para .jpg
                // otra manera seria → $extension = strtolower(pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION));
                // if ($extension == 'gif' || $extension == 'jpg' || $extension == 'jpeg') {

            if ($_FILES['imagen']['type'] == 'image/gif' ||
                $_FILES['imagen']['type'] == 'image/jpeg' ||
                $_FILES['imagen']['type'] == 'image/jpg') {

                // is_uploaded_file comprueba que el archivo temporal
                // realmente se ha subido por HTTP (seguridad).
                if (is_uploaded_file($_FILES['imagen']['tmp_name'])) {

                    // Directorio destino donde guardaremos la imagen
                    $nombreDirectorio = "../EJ 1_IMAGEN_FORMULARIO/img/";

                    // Nombre original del archivo en minúsculas
                    $nombreFichero = strtolower($_FILES['imagen']['name']);

                    // Ruta completa (directorio + nombre)
                    $nombreCompleto = $nombreDirectorio . $nombreFichero;

                    // Comprobamos que la carpeta destino exista
                    if (is_dir($nombreDirectorio)) {

                        // Añadimos el nombre y apellido del usuario delante
                        // para poder identificar el fichero después.
                        $nombreFichero = strtolower($nombre) . "_" . strtolower($apellido) . "-" . $nombreFichero;
                        $nombreCompleto = $nombreDirectorio . $nombreFichero;
                        $nombreFichero = $nombreCompleto;   // guardamos "img/nombrefichero.jpg" para el <img>

                        // Movemos el archivo desde la carpeta temporal hasta la carpeta definitiva.
                        if (move_uploaded_file($_FILES['imagen']['tmp_name'], $nombreCompleto)) {
                            echo "Fichero subido con el nombre: $nombreFichero<br>";
                        } else {
                            echo "Error al mover el archivo.";
                        }
                    } else {
                        echo 'Directorio definitivo inválido';
                    }
                } else {
                    print ("No se ha podido subir el fichero");
                }
            } else {
                // El archivo no es ni .gif ni .jpeg
                print ("La extensión del fichero no es válida (.gif o .jpeg)");
            }
        }
    }
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de usuario</title>
    <link rel="stylesheet" href="../EJ 1_IMAGEN_FORMULARIO/style.css">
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

            <!-- Mostramos la fotografía subida usando la ruta guardada -->
                 
            <p><img src="<?php echo $nombreFichero; ?>" alt="Foto usuario" width="150"></p>

            <!-- Mostramos el nombre y la dirección tal cual se escribieron -->
            <p><b>Nombre:</b> <?php echo $nombre; ?></p>
            <p><b>Apellido:</b> <?php echo $apellido; ?></p>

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

            <p><a href="../EJ 1_IMAGEN_FORMULARIO/index.php"> ← Volver al formulario</a></p>

        </div>

    <?php
        } else {
    ?>

        <!-- ============================================================
        //  2.2 PANTALLA: FORMULARIO
        // =========================================================== -->

        <h1>Formulario de registro de usuario</h1>

        <!-- IMPORTANTE: enctype="multipart/form-data" es OBLIGATORIO
             para poder enviar archivos (la fotografía) por POST.
             action apunta al propio script para procesarse a sí mismo. -->
        <form action="" method="post" enctype="multipart/form-data">

            <!-- NOMBRE -->
            <label for="nombre">Nombre:</label>
            <input type="text" name="nombre" id="nombre" required><br><br>

            <!-- APELLIDO -->
            <label for="apellido">Apellido:</label>
            <input type="text" name="apellido" id="apellido" required><br><br>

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

            <!-- FOTOGRAFÍA DEL USUARIO: input tipo file.
                 El navegador enviará el archivo en $_FILES['imagen']. -->
            <label for="imagen">Fotografía del usuario:</label>
            <input type="file" name="imagen" id="imagen"><br><br>

            <!-- BOTÓN DE ENVÍO -->
            <p><input type="submit" name="Enviar" value="Enviar"></p>

        </form>

    <?php
        }
    ?>

</body>
</html>