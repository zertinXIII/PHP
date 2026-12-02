<?php
    // 1. DATOS: array con los usuarios válidos
    $usuarios = array(
        array("nombre" => "Juan", "identificador" => "juan123", "clave" => "1"),
        array("nombre" => "Javi", "identificador" => "javi456", "clave" => "2"),
        array("nombre" => "Ceperuelo", "identificador" => "cepe789", "clave" => "3")
    );

    // 2. variables para almacenar los datos del formulario
    $autorizado = false; // al principio nadie está autorizado
    $nombre_encontrado = ""; // variable para almacenar el nombre del usuario encontrado

    // 3. procesamiento del formulario
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $identificador = $_POST["identificador"];
        $clave = $_POST["clave"];

        // 4. búsqueda del usuario en el array
        foreach ($usuarios as $usuario) {
            if ($usuario["identificador"] === $identificador && $usuario["clave"] === $clave) {
                $autorizado = true;
                $nombre_encontrado = $usuario["nombre"];
                break; // salir del bucle si se encuentra el usuario
            }
        }
    }

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado del acceso</title>
    <link rel="stylesheet" href="../EJERCICIO 2_CONTROL DE ACCESO/CONTROL_ACCESO.css">
</head>
<body>
    <div>
        <?php
        if($_SERVER["REQUEST_METHOD"] == "POST") {
            if ($autorizado) {
                echo "<h1>Bienvenido, $nombre_encontrado</h1>";
            } else {
                echo "<h1>Acceso no autorizado</h1>";
            }

             // En ambos casos mostramos el enlace de vuelta
            echo "<p><a href='../EJERCICIO 2_CONTROL DE ACCESO/EJ 2_control_de_acceso.html'>← Volver al formulario</a></p>";
        
        } else {
            echo "<p>Accede desde el <a href='../EJERCICIO 2_CONTROL DE ACCESO/EJ 2_control_de_acceso.html'>formulario de acceso</a></p>";
        }
        ?>
    </div>
    
</body>
</html>