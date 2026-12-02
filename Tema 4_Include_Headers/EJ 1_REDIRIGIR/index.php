<?php
    if ($_SERVER["REQUEST_METHOD"] === "POST") {

        $usuario = $_POST["usuario"]; // $_POST recoge el valor del campo "usuario" del formulario
        $clave   = $_POST["clave"]; // $_POST recoge el valor del campo "clave" del formulario

        // 1. Leemos todas las líneas del fichero de usuarios
        $lineas = file("../EJ 1_REDIRIGIR/usuarios.txt");

        $correcto = false;

        // 2. Recorremos cada línea del fichero
        foreach ($lineas as $linea) {

            //2.1 Quitamos espacios y saltos de línea al principio y al final
            $linea = trim($linea);

            // 2.2Separamos la línea por "," → [usuario, clave]
            $datos = explode(",", $linea);

            // 2.3 Comprobamos si coinciden usuario y clave
            if ($datos[0] == $usuario && $datos[1] == $clave) {
                $correcto = true;
            }
        }

        if ($correcto) {
            header("Location: ../EJ 1_REDIRIGIR/verdatos.php");   // redirige si las credenciales son correctas
            exit;
        } else {
            // Mensaje de espera y redirección tras 10 segundos
            header("Refresh: 10; url=../EJ 1_REDIRIGIR/index.php");
            echo "Credenciales incorrectas. Serás redirigido en 10 segundos...";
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
    <link rel="stylesheet" href="../EJ 1_REDIRIGIR/style.css">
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