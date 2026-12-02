<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../EJ 1_IMAGEN_FORMULARIO/style.css">
</head>

<body>

    <h1>Buscar fotografía de usuario</h1>

    <form action="" method="post">
        <label for="nombre">Nombre:</label>
        <input type="text" name="nombre" id="nombre" required><br><br>

        <label for="apellido">Apellido:</label>
        <input type="text" name="apellido" id="apellido" required><br><br>

        <input type="submit" value="Buscar">
    </form>

    <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            $nombre   = $_POST["nombre"]   ?? "";
            $apellido = $_POST["apellido"] ?? "";

            // Patrón que aparece en el nombre de los ficheros guardados
            $buscar = strtolower($nombre) . "_" . strtolower($apellido);

            // Directorio donde están las fotos
            $nombreDirectorio = "../EJ 1_IMAGEN_FORMULARIO/img/";

            // Leemos todos los ficheros del directorio
            $ficheros = scandir($nombreDirectorio);

            $encontrado = false;

            foreach ($ficheros as $fichero) {

                // Si el nombre del fichero contiene "nombre_apellido" 
                // strpos() devuelve la posición de la primera ocurrencia, o false si no se encuentra
                if (strpos($fichero, $buscar) !== false) {
                  echo "<p><img src='" . $nombreDirectorio . $fichero . "' width='150'></p>";
                  echo "<p>Fichero: " . $fichero . "</p>";
                  $encontrado = true;
                }
            }
            
            if (!$encontrado) {
                echo "<p>No se encontró ninguna fotografía.</p>";
            }
        }
    ?>

</body>
</html>