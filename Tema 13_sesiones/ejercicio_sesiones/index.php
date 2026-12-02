<?php
    session_start(); // Activa las sesiones
    $errores = $_SESSION['errores'] ?? []; // Recoge los errores guardados (o array vacío si no hay)
    $datos = $_SESSION['datos'] ?? []; // Recoge los datos escritos antes (o array vacío)
    session_destroy(); // Borra la sesión para que los errores no se repitan al recargar
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registro</title>
    <link rel="stylesheet" href="css/style.css"> 
</head>
<body>
    <h2>Registro de Usuario</h2>

    <form action="validacion.php" method="POST"> <!-- Envía los datos a validacion.php -->

        <label>Usuario: <input type="text" name="usuario" value="<?= $datos['usuario'] ?? '' ?>">
        <span class="error"><?= $errores['usuario'] ?? '' ?></span></label>

        <label>Nombre: <input type="text" name="name" value="<?= $datos['name'] ?? '' ?>">
        <span class="error"><?= $errores['name'] ?? '' ?></span></label>

        <label>Apellidos: <input type="text" name="apellidos" value="<?= $datos['apellidos'] ?? '' ?>">
        <span class="error"><?= $errores['apellidos'] ?? '' ?></span></label>

        <label>Edad: <input type="text" name="edad" value="<?= $datos['edad'] ?? '' ?>">
        <span class="error"><?= $errores['edad'] ?? '' ?></span></label>

        <label>DNI: <input type="text" name="dni" value="<?= $datos['dni'] ?? '' ?>">
        <span class="error"><?= $errores['dni'] ?? '' ?></span></label>

        <label>Ciudad: <input type="text" name="city" value="<?= $datos['city'] ?? '' ?>">
        <span class="error"><?= $errores['city'] ?? '' ?></span></label>

        <label>Código postal: <input type="text" name="cp" value="<?= $datos['cp'] ?? '' ?>">
        <span class="error"><?= $errores['cp'] ?? '' ?></span></label>

        <label>País: <input type="text" name="pais" value="<?= $datos['pais'] ?? '' ?>">
        <span class="error"><?= $errores['pais'] ?? '' ?></span></label>

        <label>Estudios: <input type="text" name="estudios" value="<?= $datos['estudios'] ?? '' ?>">
        <span class="error"><?= $errores['estudios'] ?? '' ?></span></label>

        <label>Idiomas: <input type="text" name="idiomas" value="<?= $datos['idiomas'] ?? '' ?>">
        <span class="error"><?= $errores['idiomas'] ?? '' ?></span></label>

        <button type="submit">Registrarse</button> <!-- Botón para enviar -->
    </form>
</body>
</html>