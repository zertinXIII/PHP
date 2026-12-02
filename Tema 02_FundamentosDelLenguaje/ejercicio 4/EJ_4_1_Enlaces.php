<!DOCTYPE html> 
<html lang="es"> 
<head> 
    <meta charset="UTF-8"> 
    <title>Tablas de multiplicar - Enlaces</title> 
    <link rel="stylesheet" href="EJ_4_1_multiplicar.css">
</head> 
<body> 
    <h1>Selecciona una tabla</h1> 
    <div class="contenedor"> <!-- Etiqueta div (división/contenedor). La clase 'contenedor' aplica estilos CSS (flexbox) -->

    <ul>

        <?php 
        // Bucle for: se inicializa $i en 1, se ejecuta mientras $i sea menor o igual a 10, y en cada vuelta $i aumenta en 1
        for ($i = 1; $i <= 10; $i++) {
            // echo: imprime el resultado en el HTML.
            // <p> es un párrafo. <a> es un enlace. 'href' indica la URL de destino.
            // La URL apunta a 'EJ_4_1_Que_Tabla_multiplicar.php' y le pasa el parámetro '?numero=$i' (ej: ?numero=1, ?numero=2...)
            // El texto del enlace muestra "Tabla del $i" dinámicamente según el valor actual del bucle.
            echo "<p><a href='EJ_4_1_Que_Tabla_multiplicar.php?numero=$i'>Tabla del $i</a></p>";
        }
        ?> 
        
    </ul>

        
    </div> 
</body> 
</html> 

