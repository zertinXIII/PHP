<?php                                                    
    $letras = "TRWAGMYFPDXBNJZSQVHLCKE";                    
    $dni = (int) $_GET["dni"];   // Recogemos el DNI del formulario y lo forzamos a entero
    $letra = $letras[$dni % 23]; // Calculamos la letra según el resto módulo 23
?>   

<!DOCTYPE html>                                          
<html lang="es">                                          
<head>                                                    
    <meta charset="UTF-8">                               
    <title>Resultado DNI</title>                         
</head>                                                   
<body>                                                    
    <h1>Resultado</h1> 

    <?php  // Abrimos PHP para el resultado
    // Mostramos el DNI completo con su letra usando echo concatenado
    echo "<p>El DNI " . $dni . " tiene la letra: <strong>" . $letra . "</strong></p>";
    ?>

    <p><a href="EJ6_2_DNI_FORMULARIO.html">← Volver</a></p>    <!-- Enlace para volver al formulario -->
    
</body>                                                   
</html>                                                   