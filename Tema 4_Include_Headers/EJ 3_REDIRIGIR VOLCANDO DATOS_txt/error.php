<?php
    $usuario = $_GET["usuario"]; // $_GET recoge el valor del parámetro "usuario" de la URL
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Error</title>
</head>
<body>
    
   <p>El usuario <?php echo $usuario; ?> no ha podido registrarse.</p>

    <p><a href="index.php">Volver a loguearse</a></p>
    <p><a href="registro.php">Registrarse</a></p>

    
</body>
</html>