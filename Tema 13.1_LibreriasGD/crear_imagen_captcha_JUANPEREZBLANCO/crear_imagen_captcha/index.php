<?php
session_start();

// Si el usuario envía el formulario (POST), comprobamos
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $respuestaUsuario = strtoupper(trim($_POST['captcha'] ?? ''));
    $respuestaCorrecta = $_SESSION['captcha'] ?? '';

    if ($respuestaUsuario === $respuestaCorrecta && !empty($respuestaCorrecta)) {
        header('Location: noerror.php');
    } else {
        header('Location: error.php');
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario CAPTCHA</title>
</head>
<body>
    <h2>Introduce el texto de la imagen</h2>
    
    <form method="POST" action="index.php">
        <!-- AQUÍ CUMPLIMOS LA REGLA DEL PROFESOR: src="crea.php" -->
        <img src="crea.php" alt="Imagen Captcha">
        
        <br><br>
        <input type="text" name="captcha" placeholder="Escribe lo que ves" required>
        <button type="submit">Comprobar</button>
    </form>
</body>
</html>