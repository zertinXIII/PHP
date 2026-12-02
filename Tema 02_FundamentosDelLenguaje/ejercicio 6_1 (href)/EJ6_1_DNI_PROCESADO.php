<?php                                                     
    $letras = "TRWAGMYFPDXBNJZSQVHLCKE";  // Cadena con las 23 letras posibles del DNI
    $dni = (int) $_GET["dni"];    // Recogemos el DNI de la URL y lo forzamos a entero
    $letra = $letras[$dni % 23]; // Calculamos la letra: resto de dividir entre 23
?>                                                        

<!DOCTYPE html>                                           
<html lang="es">                                           
<head>                                                     
    <meta charset="UTF-8">                                
    <title>Resultado DNI</title>                          
</head>                                                    
<body>                                                     
    <h1>Resultado</h1>
                                        
    <?php    // Abrimos PHP para el resultado
    
    // Mostramos el DNI completo con su letra usando echo concatenado
    echo "<p>El DNI " . $dni . " tiene la letra: <strong>" . $letra . "</strong></p>";
    
    ?>

    <p><a href="EJ6_1_DNI_ENLACES.php">← Volver</a></p>         <!-- Enlace para volver -->

</body>                                                   
</html>                                                    