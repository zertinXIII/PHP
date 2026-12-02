<?php

    if ($_SERVER["REQUEST_METHOD"] === "POST") {

        $usuario = $_POST["usuario"]; // $_POST recoge el valor del campo "usuario" del formulario
        $clave   = $_POST["clave"]; // $_POST recoge el valor del campo "clave" del formulario

        // 1. leer el fichero de usuarios y contraseñas con file_get_contents y convertirlo en un array con explode
        $contenido = file_get_contents("usuarios.txt");
        $lineas = explode("\n", trim($contenido));

        // 2. añadir el nuevo usuario y contraseña al array de usuarios (array_push)
        array_push($lineas, $usuario . "," . $clave);

        // 3. escribir el array de usuarios en el fichero de usuarios con file_put_contents
        file_put_contents("usuarios.txt", implode("\n", $lineas)); 

        // 4. redirigir a index.php
        header("Location: index.php");
        exit;

    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de registro</title>
</head>
<body>
    <h1>Formulario de registro</h1>

    <form action="" method="post">

        <p><label for="usuario">Usuario:</label>
        <input type="text" name="usuario" id="usuario"></p>

        <p><label for="clave">Clave:</label>
        <input type="password" name="clave" id="clave"></p>

        <p><input type="submit" value="Registrarse"></p>

    </form>
</body>
</html>