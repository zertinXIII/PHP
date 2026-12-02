<?php

    $nombre=$_GET["nombre"];  // Recogemos el nombre enviado por GET
    $nota=$_GET["nota"];  // Recogemos la nota y la forzamos a decimal

    // Decidimos el mensaje según la nota

    if ($nota>=5) {
        $mensaje = "Enhorabuena has aprobado" ;
        $resultado = $nota;
    } else {
        $mensaje = "Lo siento, has suspendido";
        $resultado = $nota;
    }
        
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado de la nota</title>
    <link rel="stylesheet" href="EJ7_NOTAS.css"> <!-- enlace al archivo CSS para estilos -->
</head>

<body>

    <h1>Resultado de la nota</h1>
    <?php 
        // Mostrar el mensaje y el resultado
        echo "<p>". " \"" .$nombre." \" ".$mensaje. " con una nota de " .$nota."</p>";

    ?>
    
    <p><a href="EJ7_NOTAS.html">← Volver</a></p>           <!-- Enlace para volver al formulario -->
    

</body>
</html>
