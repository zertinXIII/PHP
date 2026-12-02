<!DOCTYPE html>                                          
<html lang="es">                                          
<head>                                                    
    <meta charset="UTF-8">                               
    <title>DNI con enlaces</title>                        
</head>                                                   
<body>                                                    
    <h1>Elige un DNI</h1>                                 

    <?php                                                 
    // Array con 5 números de DNI de ejemplo
    $dnis = array(12345678, 87654321, 11111111, 22222222, 75909190); // Lista de números

    // Recorremos el array para crear un enlace por cada DNI
    foreach ($dnis as $dni) {    // Para cada número de DNI en la lista lo meto en la variable $dni
        // Creamos un enlace que envía el DNI por la URL al otro PHP
        echo("<p><a href='EJ6_1_DNI_PROCESADO.php?dni=$dni'>Ver letra del DNI $dni</a></p>"); // Enlace con parámetro
    }                                                     
    ?>                                                    
</body>                                                   
</html>                                                   