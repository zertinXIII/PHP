<!DOCTYPE html> 
<html lang="es"> 
<head> 
    <meta charset="UTF-8"> 
    <title>Tabla de multiplicar</title> 
    <link rel="stylesheet" href="EJ_4_1_multiplicar.css"> 
</head> 
<body> 
    <h1>Tabla de multiplicar</h1> 
    <div class="contenedor"> 
    
        <?php 
        // isset(): función que comprueba si una variable está definida y no es null.
        // $_GET: array superglobal que contiene los parámetros enviados por la URL.
        // Si NO existe 'numero' en la URL (!isset), entra en el else.
        if (isset($_GET["numero"])) {

            // (int): "cast" o conversión forzada a número entero. 
            // Esto evita ataques si alguien escribe texto en el parámetro de la URL (ej: ?numero=hola)
            $numero = (int) $_GET["numero"];

            // echo: imprime una etiqueta <table> de HTML con la clase 'tabla' para aplicar estilos CSS
            echo "<table class='tabla'>";
            // <tr> define una fila. <th> define una celda de encabezado.
            // colspan='2' hace que la celda ocupe el espacio de 2 columnas.
            // Se muestra "Tabla del $numero" con el número recibido.
            echo "<tr><th colspan='2'>Tabla del $numero</th></tr>";

            // Bucle for interno: $j va del 1 al 10 para generar las multiplicaciones
            for ($j = 1; $j <= 10; $j++) {
                // Variable para almacenar el resultado de la multiplicación
                $resultado = $numero * $j;
                // Abrimos una fila <tr>
                echo "<tr>";
                // Primera celda <td>: muestra la operación (ej: "3 × 4"). El símbolo × es el de multiplicar
                echo "<td>$numero × $j</td>";
                // Segunda celda <td>: muestra el resultado de la operación
                echo "<td>$resultado</td>";
                // Cerramos la fila
                echo "</tr>";
            }

            // Cerramos la tabla HTML
            echo "</table>";

        } else {
            // Si no existe el parámetro 'numero' en la URL, mostramos un mensaje de aviso
            echo "<p>No has seleccionado ninguna tabla.</p>";
        }
        ?> <!-- Cerramos PHP -->
        
        <!-- Enlace para volver a la página anterior (el menú de enlaces) -->
        <p><a href="EJ_4_1_Enlaces.php"> ← Volver al menú</a></p>
    </div>
</body> 
</html> 