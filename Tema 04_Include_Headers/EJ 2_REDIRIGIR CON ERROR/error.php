<?php
    $usuario = $_GET["usuario"]; // $_GET recoge el valor del parámetro "usuario" de la URL
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Error</title>
    <link rel="stylesheet" href="../EJ 1_REDIRIGIR/style.css">
</head>
<body>
    <h1>Credenciales incorrectas</h1>
    <p>El usuario <strong><?php echo $usuario; ?></strong> no tiene acceso.</p>
    <p>Serás redirigido a la página de inicio en 10 segundos...</p>

    <?php
        header("Refresh: 10; url=../EJ 1_REDIRIGIR/index.php"); // Redirige a index.php después de 10 segundos
    ?>
    
</body>
</html>