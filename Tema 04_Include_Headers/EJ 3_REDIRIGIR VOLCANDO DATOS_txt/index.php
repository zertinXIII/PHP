<?php

    // 1. leer el fichero de usuarios y contraseñas con file_get_contents y convertirlo en un array con explode
    $contenido = file_get_contents("usuarios.txt");

    // separar el contenido del fichero en líneas y luego separar cada línea en usuario y contraseña
    $lineas = explode("\n", trim($contenido));

    // crear un array asociativo con los usuarios y contraseñas => clave
    $usuarios = array();

    foreach ($lineas as $linea) {
        $partes = explode(",", $linea); // separar cada línea en usuario y contraseña
        if (count($partes) == 2) { // comprobar que hay dos partes (usuario y contraseña)
            $usuarios[$partes[0]] = $partes[1];
        }
    }

    if ($_SERVER["REQUEST_METHOD"] === "POST") {

        $usuario = $_POST["usuario"]; // $_POST recoge el valor del campo "usuario" del formulario
        $clave   = $_POST["clave"]; // $_POST recoge el valor del campo "clave" del formulario

        if (isset($usuarios[$usuario]) && $usuarios[$usuario] == $clave) { 
                header("Location: ../EJ 3_REDIRIGIR VOLCANDO DATOS_txt/verdatos.php");
                exit;
            } else {
                header("Location: ../EJ 3_REDIRIGIR VOLCANDO DATOS_txt/error.php?usuario=" . $usuario); // redirigir a error.php pasando el usuario como parámetro
                exit;
            }
        }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Formulario de acreditación</h1>

    <form action="" method="post">

        <p><label for="usuario">Usuario:</label>
        <input type="text" name="usuario" id="usuario"></p>

        <p><label for="clave">Clave:</label>
        <input type="password" name="clave" id="clave"></p>

        <p><input type="submit" value="Entrar"></p>

    </form>
</body>
</html>
