<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de usuario</title>
    <link rel="stylesheet" href="../EJ 1_IMAGEN_FORMULARIO/style.css">
</head>

<body>

    <h1>Buscar fotografías por tipo</h1>

    <form action="" method="post">
        <label for="tipo">Tipo de imagen:</label>
        <select name="tipo" id="tipo" required>
            <option value="">Seleccione</option>
            <option value="gif">.gif</option>
            <option value="jpg">.jpg</option>
            <option value="jpeg">.jpeg</option>
        </select><br><br>

        <input type="submit" value="Buscar">
    </form>

    <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            $tipo = $_POST["tipo"] ?? "";

            // Directorio donde están las fotos
            $nombreDirectorio = "../EJ 1_IMAGEN_FORMULARIO/img/";

            // Leemos todos los ficheros del directorio con la función scandir()
            $ficheros = scandir($nombreDirectorio);

            $encontrado = false;

            foreach ($ficheros as $fichero) {

                // Extensión del fichero 
                // pathinfo() devuelve información sobre la ruta del fichero, y PATHINFO_EXTENSION devuelve la extensión del fichero
                $extension = strtolower(pathinfo($fichero, PATHINFO_EXTENSION));

                // Si la extensión coincide con el tipo buscado
                if ($extension == $tipo) {
                  echo "<p><img src='" . $nombreDirectorio . $fichero . "' width='150'></p>"; 
                  echo "<p>Fichero: " . $fichero . "</p>";
                  $encontrado = true;
                }
            }
            

            if (!$encontrado) {
                echo "<p>No se encontró ninguna imagen de tipo ." . $tipo . "</p>";
            }
        }
        
    ?>

</body>
</html>