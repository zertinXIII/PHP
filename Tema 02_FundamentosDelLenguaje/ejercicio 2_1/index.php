<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tablas de multiplicar</title>
</head>
<body>

    <h1>Selecciona una tabla</h1>
    
    <ul>
        <?php
        // Bucle desde el 1 hasta el 10
        for ($i = 1; $i <= 10; $i++) {
            // Imprimimos el enlace con el número dinámico
            echo "<li><a href='EJ_2.1_Que_Tabla_multiplicar.php?numero=$i'>Tabla del $i</a></li>";
            
            }
        ?>
    </ul>

</body>
</html>